<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Exports\MaintenanceAssetExport;
use App\Helpers\DateTime;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;


class IncidentReportController extends Controller
{
    public function  index(Request $request)
    {
        if (have_permission('incident_report_view')) {
            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/incident-report', 'name' => 'Incident Report']
            ];

            $site_filter = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $site_asset_filter = app('GetSiteAsset')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            return view('incident_report.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_filters' => $site_filter['data'],
                'site_asset_filters' => $site_asset_filter['data'],
                'months' => DateTime::getArrayOfMonths()
            ]);
        }
        return view('errors.403');
    }

    public function show(Request $request, $uuid)
    {

        if (have_permission('incident_report_view')) {
            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/incident-report', 'name' => 'Incident Report'],
                ['link' => "/incident-report/$uuid/show", 'name' => 'Incident Report']
            ];

            $incident_report = app('GetIncidentReport')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'incident_report_uuid' => $uuid
            ]);

            if ($incident_report['data'] == null) {
                return view('errors.404');
            }

            return view('incident_report.show', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'incident_report' => $incident_report['data']
            ]);
        }
        return view('errors.403');
    }

    public function destroy($uuid)
    {
        if (have_permission('incident_report_delete')) {
            DB::beginTransaction();
            try {
                $input_dto = [
                    'incident_report_uuid' => $uuid
                ];

                app('DeleteIncidentReport')->execute($input_dto, true);
                DB::commit();

                $message = 'Incident report berhasil dihapus';
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 200);
            } catch (\Exception $ex) {
                DB::rollback();
                $message = $ex->getMessage();
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 500);
            }
        }
        return response()->json([
            'success' => false,
            'message' => "Permission denied"
        ], 403);
    }

    public function grid(Request $request)
    {
        if (have_permission('incident_report_view')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start / $request->length + 1,
                'with_pagination' => true,
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'search_param' => $request->search['value'],
                'incident_report_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                    'filter_type' => $request->filter_type,
                    'day_filter' => $request->incident_report_date_range,
                    'month_filter' => $request->month,
                    'year_filter' => $request->year,
                ])
            ]);
            $incident_report = app('GetIncidentReport')->execute($request->all());
            return datatables($incident_report['data'])->skipPaging()
                ->with([
                    "recordsTotal"    => $incident_report['pagination']['total_data'],
                    "recordsFiltered" => $incident_report['pagination']['total_data'],
                ])
                ->addColumn('action', function ($row) {
                    $action = [];
                    (have_permission('incident_report_view')) ? array_push($action, "<button class='approve-btn dropdown-item' data-url='" . route('incident.approve', [$row->uuid]) . "'>Approve</button>") : null;
                    (have_permission('incident_report_view')) ? array_push($action, "<a href='" . route('incident-report.show', [$row->uuid]) . "' class='edit dropdown-item'>Detail</a>") : null;
                    (have_permission('incident_report_delete')) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                    return generate_action_button($action);
                })
                ->addColumn('manager_name', function ($row) {
                    if ($row->manager) {
                        return $row->manager->name;
                    }
                    return '-';
                })
                ->addColumn('status', function ($row) {
                    if ($row->is_approve) {
                        return 'Approved';
                    }
                    return 'Not Approve';
                })
                ->toJson();
        }
        return view('errors.403');
    }

    public function downloadPDF(Request $request, $uuid)
    {
        if (have_permission('incident_report_view')) {

            $incident_report = app('GetIncidentReport')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'incident_report_uuid' => $uuid
            ]);

            $qr_image = app('GenerateQrImage')->execute([
                'site_asset_uuid' => $incident_report['data']->siteAsset->uuid
            ]);

            if ($incident_report['data'] == null) {
                return view('errors.404');
            }

            $pdf = PDF::loadView('pdf.incident_report.incident_report', [
                'data' => $incident_report['data'],
                'qr_image' => $qr_image['data']
            ]);

            return $pdf->stream($incident_report['data']->incident . "-statistic.pdf");

        }

        return view('errors.403');
    }

    public function approve (Request $request)
    {
        DB::beginTransaction();
        try {
            $input_dto = [
                'incident_report_uuid' => $request->incident_report_uuid,
                'manager_uuid' => auth()->user()->uuid,
            ];

            $data = app('ApproveIncidentReport')->execute($input_dto, true);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $data['message'],
                'data' => $data['data']
            ], 200);
        } catch (\Exception $ex) {
            DB::rollback();
            $message = $ex->getMessage();
            return response()->json([
                'success' => false,
                'message' => $message
            ], 500);
        }
    }
}
