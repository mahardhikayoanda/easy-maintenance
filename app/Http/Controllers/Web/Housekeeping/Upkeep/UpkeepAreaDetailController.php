<?php

namespace App\Http\Controllers\Web\Housekeeping\Upkeep;

use App\Exports\HSKUpkeepScheduleAreaReport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Maatwebsite\Excel\Facades\Excel;

class UpkeepAreaDetailController extends Controller
{
    public function index($upkeep_schedule_uuid, $upkeep_area_uuid = null)
    {
        if (have_permission('upkeep_schedule_view')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/housekeeping/upkeep-schedule','name'=>'Jadwal Upkeep'],
                ['link' => "/housekeeping/upkeep-schedule/$upkeep_schedule_uuid/upkeep-area-detail",'name'=>'Upkeep Area Detail']
            ];

            $upkeep_schedule = app('GetUpkeepScheduleService')->execute([
                'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
                'site_id_in' => Auth::user()->arrayOfSiteAccess(),
                'with' => [
                    'upkeepScheduleAreas.area',
                    'upkeepScheduleAreas.housekeepingOnAreaUpkeep.housekeeping',
                    'upkeepScheduleAreas.upkeepScheduleAreaReports.checkUpItem',
                    'upkeepScheduleAreas.upkeepScheduleAreaReports.upkeepScheduleAreaReportImages.photo',
                    'upkeepScheduleAreas.upkeepScheduleAreaComplaintInformation'
                ]
            ]);

            if (empty($upkeep_schedule['data']) or
                $upkeep_schedule['data'] == null) {
                return view('errors.404');
            }

            if ($upkeep_area_uuid != null) {
                $upkeep_area = app('GetUpkeepScheduleAreaService')->execute([
                    'upkeep_schedule_area_uuid' => $upkeep_area_uuid,
                    'with' => ['area', 'housekeepingOnAreaUpkeep.housekeeping', 'upkeepSchedule']
                ]);
                if (empty($upkeep_area['data']) or
                    $upkeep_area['data'] == null) {
                    return view('errors.404');
                }
            }

            return view('housekeeping.upkeep.upkeep_area_detail.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'upkeep_schedule' => $upkeep_schedule['data'],
                'upkeep_area' => $upkeep_area['data'] ?? null,
                'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
                'upkeep_area_uuid' => $upkeep_area_uuid
            ]);
        }
        return view('errors.403');
    }

    public function list(Request $req, $upkeep_schedule_uuid) {
        if (!have_permission('upkeep_schedule_approve_or_reject')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $req->merge([
            'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
            'with_pagination' => true,
        ]);

        $data = app('GetUpkeepScheduleAreaService')->execute($req->all());

        $parsed_data = $data['data']->map(function ($item) {
            return [
                'uuid' => $item->uuid,
                'area' => $item->area,
                'housekeeping' => $item->housekeepingOnAreaUpkeep->map(function ($item) {
                    return [
                        'uuid' => $item->housekeeping->uuid,
                        'name' => $item->housekeeping->name
                    ];
                }),
                'datetime' => $item->upkeepSchedule->datetime,
                'status' => $item->upkeepSchedule->upkeep_status,
                'version' => $item->version,
            ];
        });
        return response()->json([
            'success' => true,
            'data' => $parsed_data,
            'message' => $data['message'],
        ], 200);
    }

    public function multipleApproveUpkeepSchedule(Request $request, $upkeep_schedule_uuid) {
        if (!have_permission('upkeep_schedule_approve_or_reject')) {
            return view("errors.403");
        }

        $request->merge([
            'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
        ]);

        $upkeep_schedule = app('GetUpkeepScheduleService')->execute([
            'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
            'with' => ['upkeepScheduleAreas']
        ]);

        if (empty($upkeep_schedule['data']) or
            $upkeep_schedule['data'] == null) {
            return response()->json([
                'success' => false,
                'message' => 'Upkeep schedule not found'
            ], 404);
        }

        $result = app('ApproveOrRejectUpkeepScheduleService')->execute([
            'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
            'is_approved' => true,
            'manager_uuid' => Auth::user()->uuid,
            'version' => $upkeep_schedule['data']->version,
        ]);

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function rejectMultiple(Request $request, $upkeep_schedule_uuid) {
        if (!have_permission('upkeep_schedule_approve_or_reject')) {
            return view("errors.403");
        }

        $upkeep_schedule = app('GetUpkeepScheduleService')->execute([
            'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
            'with' => ['upkeepScheduleAreas']
        ]);

        if (empty($upkeep_schedule['data']) or
            $upkeep_schedule['data'] == null) {
            return response()->json([
                'success' => false,
                'message' => 'Upkeep schedule not found'
            ], 404);
        }

        $payload = [
                'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
                'is_approved' => false,
                'manager_uuid' => Auth::user()->uuid,
                'reject_remark' => null,
                'upkeep_schedule_area_reject' => collect($request->input('rejected_areas', []))->map(function ($item) {
                    return [
                        'uuid' => $item['uuid'] ?? null,
                        'reject_remark' => $item['reject_remark'] ?? null,
                        'version' => $item['version'] ?? null,
                    ];
                })->all(),
                'version' => $upkeep_schedule['data']->version,
        ];

        $result = app('ApproveOrRejectUpkeepScheduleService')->execute($payload);

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }
    public function listUpkeepAreaHistory($upkeep_schedule_uuid)
    {
        if (have_permission('upkeep_schedule_view')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/housekeeping/upkeep-schedule','name'=>'Jadwal Upkeep'],
                ['link' => "/housekeeping/upkeep-schedule/$upkeep_schedule_uuid/upkeep-area-detail",'name'=>'Upkeep Area Detail']
            ];

            $upkeep_schedule = app('GetUpkeepScheduleService')->execute([
                'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
                'site_id_in' => Auth::user()->arrayOfSiteAccess()
            ]);

            if (empty($upkeep_schedule['data']) or
                $upkeep_schedule['data'] == null) {
                return view('errors.404');
            }

            return view('housekeeping.upkeep.upkeep_area_detail.list', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'upkeep_schedule' => $upkeep_schedule['data'],
                'upkeep_schedule_uuid' => $upkeep_schedule_uuid
            ]);
        }
        return view('errors.403');
    }


    public function grid(Request $request, $upkeep_schedule_uuid)
    {
        if (have_permission('upkeep_schedule_view')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value'],
                'sort_by' => 'created_at',
                'sort_type' => 'desc',
                'site_id_in' => Auth::user()->arrayOfSiteAccess(),
                'null_datetime' => true,
                'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
            ]);

            $data = app('GetUpkeepScheduleAreaService')->execute($request->all());

            return datatables($data['data'])->skipPaging()
                ->with([
                    "recordsTotal" => $data['pagination']['total_data'] ?? count($data['data']),
                    "recordsFiltered" => $data['pagination']['total_data'] ?? count($data['data']),
                ])
                ->rawColumns(['action', 'areas', 'upkeep_status'])
                ->addColumn('area', function ($row) {
                    return $row->area?->name ?? '-';
                })
                ->addColumn('upkeep_status', function ($row) {
                    return "<div class='well'><b>".$row->upkeepSchedule->upkeep_status."</b></div>";
                })
                ->addColumn('datetime', function ($row) {
                    return $row->upkeepSchedule->datetime ?? '-';
                })
                ->addColumn('action', function ($row) use ($upkeep_schedule_uuid) {
                $action = [];
                if (have_permission('upkeep_schedule_view')) {
                    array_push($action, "<a href='".route('housekeeping.upkeep-area-detail', [$upkeep_schedule_uuid, $row->uuid])."' class='dropdown-item'>View Detail</a>");
                }
                return generate_action_button($action);
            })
                ->toJson();
        }
        return response()->json([
            'success' => false
        ], 403);
    }

    public function downloadPDF($upkeep_schedule_uuid, $upkeep_area_uuid, Request $req)
    {
        if (!have_permission('upkeep_schedule_view')) {
            return view('errors.403');
        }

        $req->merge([
            'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
            'upkeep_schedule_area_uuid' => $upkeep_area_uuid,
            'with' => [
                'area.areaLocation.site',
                'housekeepingOnAreaUpkeep.housekeeping',
                'upkeepSchedule',
                'upkeepScheduleAreaReports.checkUpItem',
                'upkeepScheduleAreaReports.upkeepScheduleAreaReportImages.photo',
                'upkeepScheduleAreaReports.upkeepReportConditions',
                'upkeepSchedule.site.photo',
                'upkeepSchedule.createdBy',
            ]
        ]);

        $data = app('GetUpkeepScheduleAreaService')->execute($req->all());

        if (empty($data['data']) || $data['data'] == null) {
            return view('errors.404');
        }

        $qr_image = app('GenerateQrInternalAreaImage')->execute([
            'area_uuid' => $data['data']->area->uuid,
            'type' => 'housekeeping'
        ]);

        $area_name = $data['data']->area->name;

        $pdf = PDF::loadView('pdf.housekeeping.housekeeping_upkeep_area_report', [
            'data' => $data['data'],
            'qr_image' => $qr_image['data']
        ]);

        return $pdf->stream("upkeep-$area_name-report.pdf");
    }

    public function downloadExcel($upkeep_schedule_uuid, $upkeep_area_uuid, Request $req)
    {
        if (!have_permission('upkeep_schedule_view')) {
            return view('errors.403');
        }

        $req->merge([
            'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
            'upkeep_schedule_area_uuid' => $upkeep_area_uuid,
            'with' => [
                'area.areaLocation.site',
                'housekeepingOnAreaUpkeep.housekeeping',
                'upkeepSchedule',
                'upkeepScheduleAreaReports.checkUpItem',
                'upkeepScheduleAreaReports.upkeepScheduleAreaReportImages.photo',
                'upkeepScheduleAreaReports.upkeepReportConditions',
                'upkeepSchedule.site.photo',
                'upkeepSchedule.createdBy',
            ]
        ]);

        $data = app('GetUpkeepScheduleAreaService')->execute($req->all());

        if (empty($data['data']) || $data['data'] == null) {
            return view('errors.404');
        }

        $qr_image = app('GenerateQrInternalAreaImage')->execute([
            'area_uuid' => $data['data']->area->uuid,
            'type' => 'housekeeping'
        ]);

        $area_name = $data['data']->area->name;

        return Excel::download(new HSKUpkeepScheduleAreaReport([
            'data' => $data['data'],
            'qr_image' => $qr_image['data']
        ]), $area_name . '_daily_site_report.xlsx');
    }
}

