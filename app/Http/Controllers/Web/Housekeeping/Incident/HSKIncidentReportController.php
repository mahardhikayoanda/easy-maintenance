<?php

namespace App\Http\Controllers\Web\Housekeeping\Incident;

use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Helpers\DateTime;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Housekeeping\Incident\DeleteHSKIncidentReportRequest;
use App\Http\Requests\Web\Housekeeping\Incident\DetailHSKIncidentReportRequest;
use App\Http\Requests\Web\Housekeeping\Incident\DownloadHSKIncidentReportRequest;
use App\Http\Requests\Web\Housekeeping\Incident\GetHSKIncidentReportRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HSKIncidentReportController extends Controller
{
    public function  index(GetHSKIncidentReportRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/housekeeping/incident-report', 'name' => 'Housekeeping Incident Report']
        ];

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $site_filter = app('GetSite')->execute([
            'site_id_in' => $user->arrayOfSiteAccess()
        ]);

        return view('housekeeping.incident_report.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'site_filters' => $site_filter['data'],
            'months' => DateTime::getArrayOfMonths(),
        ]);
    }

    public function detail(DetailHSKIncidentReportRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/housekeeping/incident-report', 'name' => 'Incident Report'],
            ['link' => "/housekeeping/incident-report/$request->hsk_incident_report_uuid/detail", 'name' => 'Detail Incident Report']
        ];

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $housekeeping_incident_report = app('GetHSKIncidentReportService')->execute([
            'site_id_in' => $user->arrayOfSiteAccess(),
            'hsk_incident_report_uuid' => $request->hsk_incident_report_uuid,
        ]);

        if ($housekeeping_incident_report['data'] == null) {
            return view('errors.404');
        }

        return view('housekeeping.incident_report.detail', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'hsk_incident_report' => $housekeeping_incident_report['data']
        ]);
    }

    public function destroy(DeleteHSKIncidentReportRequest $request)
    {
        DB::beginTransaction();
        try {
            $input_dto = [
                'hsk_incident_report_uuid' => $request->hsk_incident_report_uuid
            ];

            app('DeleteHSKIncidentReportService')->execute($input_dto, true);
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

    public function grid(GetHSKIncidentReportRequest $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start / $request->length + 1,
            'with_pagination' => true,
            'with' => ['housekeeper','manager','area.areaLocation.site','incidentReportImage.photo'],
            'site_id_in' => $user->arrayOfSiteAccess(),
            'search_param' => $request->search['value'],
        ]);
        $housekeeping_incident_report = app('GetHSKIncidentReportService')->execute($request->all());
        return datatables($housekeeping_incident_report['data'])->skipPaging()
            ->with([
                "recordsTotal"    => $housekeeping_incident_report['pagination']['total_data'],
                "recordsFiltered" => $housekeeping_incident_report['pagination']['total_data'],
            ])
            ->rawColumns(['action', 'manager_name', 'status', 'incident_location'])
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('housekeeping_incident_report_detail') && !$row->is_approve) ? array_push($action, "<button class='approve-btn dropdown-item' data-url='" . route('housekeeping.incident.approve', [$row->uuid]) . "'>Approve</button>") : null;
                (have_permission('housekeeping_incident_report_detail')) ? array_push($action, "<a href='" . route('housekeeping.incident.detail', [$row->uuid]) . "' class='edit dropdown-item'>Detail</a>") : null;
                (have_permission('housekeeping_incident_report_delete')) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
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
                return "Site : <b>" . $row->area->areaLocation->site->name . "</b><br>" .
                    "Location : <b>" . $row->area->areaLocation->name . "</b><br>" .
                    "Area : <b>" . $row->area->name . "</b>";
            })
            ->toJson();
    }

    public function downloadPDF(DownloadHSKIncidentReportRequest $request)
    {
        $housekeeping_incident_report = app('GetHSKIncidentReportService')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'hsk_incident_report_uuid' => $request->hsk_incident_report_uuid,
        ], true);
        
        $qr_image = app('GenerateQrInternalAreaImage')->execute([
            'area_uuid' => $housekeeping_incident_report['data']->area->uuid,
            'type' => 'housekeeping'
        ]);

        if ($housekeeping_incident_report['data'] == null) {
            return view('errors.404');
        }

        $pdf = PDF::loadView('pdf.housekeeping.housekeeping_incident_report', [
            'data' => $housekeeping_incident_report['data'],
            'qr_image' => $qr_image['data']
        ]);

        return $pdf->stream($housekeeping_incident_report['data']->incident . "-incident-report.pdf");
    }

    public function getAreaLocation (GetHSKIncidentReportRequest $request, $site_uuid = null)
    {
        $request->merge(['site_uuid' => $site_uuid]);
        $data = app('GetHSKAreaLocationService')->execute($request->all());

        return response()->json([
            'success' => ( isset($data['error']) ? false : true ),
            'message' =>$data['message'],
            'data' =>$data['data'],
            'pagination' => $data['pagination'] ?? null
        ], $data['response_code']);        
    }

    public function getArea (GetHSKIncidentReportRequest $request, $area_location_uuid = null)
    {
        $request->merge(['area_location_uuid' => $area_location_uuid]);
        $data = app('GetHSKAreaService')->execute($request->all());

        return response()->json([
            'success' => ( isset($data['error']) ? false : true ),
            'message' =>$data['message'],
            'data' =>$data['data'],
            'pagination' => $data['pagination'] ?? null
        ], $data['response_code']);
    }

    public function approve (GetHSKIncidentReportRequest $request)
    {
        DB::beginTransaction();
        try {
            $input_dto = [
                'hsk_incident_report_uuid' => $request->hsk_incident_report_uuid,
                'manager_uuid' => auth()->user()->uuid,
            ];

            $data = app('ApproveHSKIncidentReportService')->execute($input_dto, true);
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
