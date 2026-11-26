<?php

namespace App\Http\Controllers\Web\Security\Patrol;

use App\Exports\SCRPatrolScheduleAreaReport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Maatwebsite\Excel\Facades\Excel;

class PatrolAreaDetailController extends Controller
{
    public function index($patrol_schedule_uuid, $patrol_area_uuid = null)
    {
        if (have_permission('patrol_schedule_view')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/security/patrol-schedule','name'=>'Jadwal Patroli'],
                ['link' => "/security/patrol-schedule/$patrol_schedule_uuid/patrol-area-detail",'name'=>'Patrol Area Detail']
            ];

            $patrol_schedule = app('GetPatrolScheduleService')->execute([
                'patrol_schedule_uuid' => $patrol_schedule_uuid,
                'site_id_in' => Auth::user()->arrayOfSiteAccess()
            ]);

            if (empty($patrol_schedule['data']) or
                $patrol_schedule['data'] == null) {
                return view('errors.404');
            }

            if ($patrol_area_uuid != null) {
                $patrol_area = app('GetPatrolScheduleAreaService')->execute([
                    'patrol_schedule_area_uuid' => $patrol_area_uuid,
                    'with' => [
                        'area',
                        'securityOnAreaPatrol.security',
                        'patrolSchedule',
                        'patrolScheduleAreaReports.checkUpItem',
                        'patrolScheduleAreaReports.patrolScheduleAreaReportImages.photo',
                        'patrolScheduleAreaComplaintInformation'
                    ]
                ]);
                if (empty($patrol_area['data']) or
                    $patrol_area['data'] == null) {
                    return view('errors.404');
                }
            }

            return view('security.patrol.patrol_area_detail.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'patrol_schedule' => $patrol_schedule['data'],
                'patrol_area' => $patrol_area['data'] ?? null,
                'patrol_schedule_uuid' => $patrol_schedule_uuid,
                'patrol_area_uuid' => $patrol_area_uuid
            ]);
        }
        return view('errors.403');
    }

    public function listPatrolAreaHistory($patrol_schedule_uuid)
    {
        if (have_permission('patrol_schedule_view')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/security/patrol-schedule','name'=>'Jadwal Patroli'],
                ['link' => "/security/patrol-schedule/$patrol_schedule_uuid/patrol-area-detail",'name'=>'Patrol Area Detail']
            ];

            $patrol_schedule = app('GetPatrolScheduleService')->execute([
                'patrol_schedule_uuid' => $patrol_schedule_uuid,
                'site_id_in' => Auth::user()->arrayOfSiteAccess()
            ]);

            if (empty($patrol_schedule['data']) or
                $patrol_schedule['data'] == null) {
                return view('errors.404');
            }

            return view('security.patrol.patrol_area_detail.list', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'patrol_schedule' => $patrol_schedule['data'],
                'patrol_schedule_uuid' => $patrol_schedule_uuid
            ]);
        }
        return view('errors.403');
    }


    public function grid(Request $request, $patrol_schedule_uuid)
    {
        if (have_permission('patrol_schedule_view')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value'],
                'sort_by' => 'created_at',
                'sort_type' => 'desc',
                'site_id_in' => Auth::user()->arrayOfSiteAccess(),
                'null_datetime' => true,
                'patrol_schedule_uuid' => $patrol_schedule_uuid,
            ]);

            $data = app('GetPatrolScheduleAreaService')->execute($request->all());

            return datatables($data['data'])->skipPaging()
                ->with([
                    "recordsTotal" => $data['pagination']['total_data'] ?? count($data['data']),
                    "recordsFiltered" => $data['pagination']['total_data'] ?? count($data['data']),
                ])
                ->rawColumns(['action', 'areas', 'patrol_status'])
                ->addColumn('area', function ($row) {
                    return $row->area?->name ?? '-';
                })
                ->addColumn('patrol_status', function ($row) {
                    return "<div class='well'><b>".$row->patrolSchedule->patrol_status."</b></div>";
                })
                ->addColumn('datetime', function ($row) {
                    return $row->patrolSchedule->datetime ?? '-';
                })
                ->addColumn('action', function ($row) use ($patrol_schedule_uuid) {
                $action = [];
                if (have_permission('patrol_schedule_view') and in_array($row->patrolSchedule->status,[2,5])) {
                    array_push($action, "<a href='".route('security.patrol-area-detail', [$patrol_schedule_uuid, $row->uuid])."' class='dropdown-item'>View Detail</a>");
                }
                return generate_action_button($action);
            })
                ->toJson();
        }
        return response()->json([
            'success' => false
        ], 403);
    }

    public function list(Request $req, $patrol_schedule_uuid) {
        if (!have_permission('patrol_schedule_approve_or_reject')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $req->merge([
            'patrol_schedule_uuid' => $patrol_schedule_uuid,
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
            'with_pagination' => true,
        ]);

        $data = app('GetPatrolScheduleAreaService')->execute($req->all());

        $parsed_data = $data['data']->map(function ($item) {
            return [
                'uuid' => $item->uuid,
                'area' => $item->area,
                'securities' => $item->securityOnAreaPatrol->map(function ($item) {
                    return [
                        'uuid' => $item->security->uuid,
                        'name' => $item->security->name
                    ];
                }),
                'datetime' => $item->patrolSchedule->datetime,
                'status' => $item->patrolSchedule->patrol_status,
                'version' => $item->version,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $parsed_data,
            'message' => $data['message'],
        ], 200);
    }

    public function multipleApprovePatrolSchedule(Request $request, $patrol_schedule_uuid) {
        if (!have_permission('patrol_schedule_approve_or_reject')) {
            return view("errors.403");
        }

        $request->merge([
            'patrol_schedule_uuid' => $patrol_schedule_uuid,
        ]);

        $patrol_schedule = app('GetPatrolScheduleService')->execute([
            'patrol_schedule_uuid' => $patrol_schedule_uuid,
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
            'with' => ['patrolScheduleAreas']
        ]);

        if (empty($patrol_schedule['data']) or
            $patrol_schedule['data'] == null) {
            return response()->json([
                'success' => false,
                'message' => 'Patrol schedule not found'
            ], 404);
        }

        $result = app('ApproveOrRejectPatrolScheduleService')->execute([
            'patrol_schedule_uuid' => $patrol_schedule_uuid,
            'is_approved' => true,
            'manager_uuid' => Auth::user()->uuid,
            'version' => $patrol_schedule['data']->version,
        ]);

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function rejectMultiple(Request $request, $patrol_schedule_uuid) {
        if (!have_permission('patrol_schedule_approve_or_reject')) {
            return view("errors.403");
        }

        $request->merge([
            'patrol_schedule_uuid' => $patrol_schedule_uuid,
        ]);

        $patrol_schedule = app('GetPatrolScheduleService')->execute([
            'patrol_schedule_uuid' => $patrol_schedule_uuid,
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
            'with' => ['patrolScheduleAreas']
        ]);

        if (empty($patrol_schedule['data']) or
            $patrol_schedule['data'] == null) {
            return response()->json([   
                'success' => false,
                'message' => 'Patrol schedule not found'
            ], 404);
        }

        $result = app('ApproveOrRejectPatrolScheduleService')->execute([
            'patrol_schedule_uuid' => $patrol_schedule_uuid,
            'is_approved' => false,
            'manager_uuid' => Auth::user()->uuid,
            'version' => $patrol_schedule['data']->version,
            'reject_remark' => null,
            'patrol_schedule_area_reject' => collect($request->input('rejected_areas', []))->map(function ($item) {
                return [
                    'uuid' => $item['uuid'] ?? null,
                    'reject_remark' => $item['reject_remark'] ?? null,
                    'version' => $item['version'] ?? null,
                ];
            })->all(),
        ]);

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function getActivities(Request $request, $patrol_area_uuid)
    {
        if (!have_permission('patrol_schedule_view')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->merge([
            'patrol_schedule_area_uuid' => $patrol_area_uuid,
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
        ]);

        $result = app('GetPatrolAreaActivitiesService')->execute($request->all());

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function downloadPDF ($patrol_schedule_uuid,$patrol_area_uuid, Request $req) {
        $req->merge([
            'patrol_schedule_uuid' => $patrol_schedule_uuid,
            'patrol_schedule_area_uuid' => $patrol_area_uuid,
        ]);

        $data = app('GetPatrolScheduleAreaService')->execute($req->all());

        $qr_image = app('GenerateQrInternalAreaImage')->execute([
            'area_uuid' => $data['data']->area->uuid,
            'type' => 'security'
        ]);

        $area_name = $data['data']->area->name;

        $pdf = PDF::loadView('pdf.security.security_patrol_area_report', [
            'data' => $data['data'],
            'qr_image' => $qr_image['data']
        ]);
        
        return $pdf->stream("patrol-$area_name-report-$req->maintenance_date_range.pdf");
    }

    public function downloadExcel ($patrol_schedule_uuid,$patrol_area_uuid, Request $req) {
        $req->merge([
            'patrol_schedule_uuid' => $patrol_schedule_uuid,
            'patrol_schedule_area_uuid' => $patrol_area_uuid,
        ]);

        $data = app('GetPatrolScheduleAreaService')->execute($req->all());
        
        $qr_image = app('GenerateQrInternalAreaImage')->execute([
            'area_uuid' => $data['data']->area->uuid,
            'type' => 'security'
        ]);

        $area_name = $data['data']->area->name;

        return Excel::download(new SCRPatrolScheduleAreaReport ([
            'data' => $data['data'],
            'qr_image' => $qr_image['data']
        ]), $area_name.'_daily_site_report.xlsx');
    }
}
