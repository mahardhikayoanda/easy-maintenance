<?php

namespace App\Http\Controllers\Web\Security\Incident;

use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Helpers\DateTime;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Security\Incident\DeleteSCRIncidentReportRequest;
use App\Http\Requests\Web\Security\Incident\DetailSCRIncidentReportRequest;
use App\Http\Requests\Web\Security\Incident\DownloadSCRIncidentReportRequest;
use App\Http\Requests\Web\Security\Incident\GetSCRIncidentReportRequest;
use Illuminate\Support\Facades\DB;

class SCRIncidentReportController extends Controller
{
    public function  index(GetSCRIncidentReportRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/security/incident-report', 'name' => 'Security Incident Report']
        ];

        $site_filter = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        $site_asset_filter = app('GetSiteAsset')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        return view('security.incident_report.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'site_filters' => $site_filter['data'],
            'site_asset_filters' => $site_asset_filter['data'],
            'months' => DateTime::getArrayOfMonths()
        ]);
    }

    public function detail(DetailSCRIncidentReportRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/security/incident-report', 'name' => 'Incident Report'],
            ['link' => "/security/incident-report/$request->scr_incident_report_uuid/detail", 'name' => 'Detail Incident Report']
        ];

        $security_incident_report = app('GetSCRIncidentReportService')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'scr_incident_report_uuid' => $request->scr_incident_report_uuid,
        ]);

        if ($security_incident_report['data'] == null) {
            return view('errors.404');
        }

        return view('security.incident_report.detail', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'scr_incident_report' => $security_incident_report['data']
        ]);
    }

    public function destroy(DeleteSCRIncidentReportRequest $request)
    {
        DB::beginTransaction();
        try {
            $input_dto = [
                'scr_incident_report_uuid' => $request->scr_incident_report_uuid
            ];

            app('DeleteSCRIncidentReportService')->execute($input_dto, true);
            DB::commit();

            $message = 'Security incident report berhasil dihapus';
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

    public function grid(GetSCRIncidentReportRequest $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start / $request->length + 1,
            'with_pagination' => true,
            'with' => ['security','manager','securityArea.areaLocation.site','incidentReportImage.photo'],
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'search_param' => $request->search['value'],
        ]);
        $security_incident_report = app('GetSCRIncidentReportService')->execute($request->all());
        return datatables($security_incident_report['data'])->skipPaging()
            ->with([
                "recordsTotal"    => $security_incident_report['pagination']['total_data'],
                "recordsFiltered" => $security_incident_report['pagination']['total_data'],
            ])
            ->rawColumns(['action', 'manager_name', 'status', 'incident_location'])
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('security_incident_report_detail') && !$row->is_approve) ? array_push($action, "<button class='approve-btn dropdown-item' data-url='" . route('security.incident.approve', [$row->uuid]) . "'>Approve</button>") : null;
                (have_permission('security_incident_report_detail')) ? array_push($action, "<a href='" . route('security.incident.detail', [$row->uuid]) . "' class='edit dropdown-item'>Detail</a>") : null;
                (have_permission('security_incident_report_delete')) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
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
            ->addColumn('incident_location', function ($row) {
                return "Site : <b>" . $row->securityArea->areaLocation->site->name . "</b><br>" .
                    "Location : <b>" . $row->securityArea->areaLocation->name . "</b><br>" .
                    "Area : <b>" . $row->securityArea->name . "</b>";
            })
            ->toJson();
    }

    public function downloadPDF(DownloadSCRIncidentReportRequest $request)
    {
        $security_incident_report = app('GetSCRIncidentReportService')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'scr_incident_report_uuid' => $request->scr_incident_report_uuid,
        ], true);
        
        $qr_image = app('GenerateQrInternalAreaImage')->execute([
            'area_uuid' => $security_incident_report['data']->securityArea->uuid,
            'type' => 'security'
        ]);

        if ($security_incident_report['data'] == null) {
            return view('errors.404');
        }

        $pdf = PDF::loadView('pdf.security.security_incident_report', [
            'data' => $security_incident_report['data'],
            'qr_image' => $qr_image['data']
        ]);

        return $pdf->stream($security_incident_report['data']->incident . "-incident-report.pdf");
    }

    public function getAreaLocation (GetSCRIncidentReportRequest $request, $site_uuid = null)
    {
        $request->merge(['site_uuid' => $site_uuid]);
        $data = app('GetSCRAreaLocationService')->execute($request->all());

        return response()->json([
            'success' => ( isset($data['error']) ? false : true ),
            'message' =>$data['message'],
            'data' =>$data['data'],
            'pagination' => $data['pagination'] ?? null
        ], $data['response_code']);        
    }

    public function getArea (GetSCRIncidentReportRequest $request, $area_location_uuid = null)
    {
        $request->merge(['area_location_uuid' => $area_location_uuid]);
        $data = app('GetSCRAreaService')->execute($request->all());

        return response()->json([
            'success' => ( isset($data['error']) ? false : true ),
            'message' =>$data['message'],
            'data' =>$data['data'],
            'pagination' => $data['pagination'] ?? null
        ], $data['response_code']);        
    }

    public function approve (GetSCRIncidentReportRequest $request)
    {
        DB::beginTransaction();
        try {
            $input_dto = [
                'scr_incident_report_uuid' => $request->scr_incident_report_uuid,
                'manager_uuid' => auth()->user()->uuid,
            ];

            $data = app('ApproveSCRIncidentReportService')->execute($input_dto, true);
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
