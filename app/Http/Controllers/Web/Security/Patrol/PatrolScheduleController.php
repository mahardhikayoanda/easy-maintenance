<?php

namespace App\Http\Controllers\Web\Security\Patrol;

use App\Helpers\DateTime;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Security\PatrolSchedule\DeletePatrolScheduleRequest;
use App\Http\Requests\Web\Security\PatrolSchedule\GetPatrolScheduleRequest;
use App\Http\Requests\Web\Security\PatrolSchedule\StorePatrolScheduleRequest;
use App\Http\Requests\Web\Security\PatrolSchedule\UpdatePatrolScheduleRequest;
use App\Models\Site;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class PatrolScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(GetPatrolScheduleRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/security/patrol-schedule', 'name' => 'Jadwal Patroli']
        ];

        $site_filter = app('GetSite')->execute([
            'site_id_in' => Auth::user()->arrayOfSiteAccess()
        ]);

        $patrol_type_filter = app('GetPatrolTypeService')->execute([]);
        $patrol_schedule_status_filter = [
            1 => "Baru",
            2 => "Berjalan",
            3 => "Approval",
            4 => "Tunda",
            5 => "Selesai"
        ];

        $security_filter = app('GetSecurityService')->execute([]);

        return view('security.patrol.patrol_schedule.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'months' => DateTime::getArrayOfMonths(),
            'site_filter' => $site_filter['data'],
            'patrol_type_filter' => $patrol_type_filter['data'],
            'patrol_schedule_status_filter' => $patrol_schedule_status_filter,
            'security_filter' => $security_filter['data'],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(StorePatrolScheduleRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/security/patrol-schedule', 'name' => 'Jadwal Patroli'],
            ['link' => '/security/patrol-schedule/create', 'name' => 'Create']
        ];

        $site = app('GetSite')->execute([
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
        ]);

        $patrol_recurence_type = app('GetPatrolRecurrenceTypeService')->execute([]);

        return view('security.patrol.patrol_schedule.create', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'sites' => $site['data'],
            'patrol_recurence_type' => $patrol_recurence_type['data'],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePatrolScheduleRequest $request)
    {
        $request->merge([
            'manager_uuid' => isset($request->manager_uuid) && $request->manager_uuid != '' ? $request->manager_uuid : Auth::user()->uuid,
        ]);

        if ($request->patrol_type_id == 1) {
            $results = app('CreateRecurringPatrolScheduleService')->execute($request->all());
        } else {
            $results = app('CreateComplaintPatrolScheduleService')->execute($request->all());
        }

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $uuid
     * @return \Illuminate\Http\Response
     */
    public function show($uuid, GetPatrolScheduleRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/security/patrol-schedule', 'name' => 'Jadwal Patroli'],
            ['link' => "/security/patrol-schedule/$uuid", 'name' => 'Detail']
        ];

        $patrol_schedule = app('GetPatrolScheduleService')->execute([
            'patrol_schedule_uuid' => $uuid,
        ]);

        if (empty($patrol_schedule['data'])) {
            return view('errors.404');
        }

        return view('security.patrol.patrol_schedule.show', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'patrol_schedule' => $patrol_schedule['data'],
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit( $uuid, UpdatePatrolScheduleRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/security/patrol-schedule', 'name' => 'Jadwal Patroli'],
            ['link' => "/security/patrol-schedule/$uuid/edit", 'name' => 'Edit']
        ];

        $patrol_schedule = app('GetPatrolScheduleService')->execute([
            'patrol_schedule_uuid' => $uuid
        ]);

        if (empty($patrol_schedule['data'])) {
            return view('errors.404');
        }

        $site = app('GetSite')->execute([
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
        ]);

        $site_managers = app('GetSCRSiteManagerService')->execute([
            'site_uuid' => $patrol_schedule['data']->site->uuid,
        ]);

        $technicians = app('GetAvailableSecurityService')->execute([
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
        ]);

        $patrol_recurence_type = app('GetPatrolRecurrenceTypeService')->execute([]);

        return view('security.patrol.patrol_schedule.edit', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'sites' => $site['data'],
            'patrol_schedule' => $patrol_schedule['data'],
            'patrol_recurence_type' => $patrol_recurence_type['data'],
            'technicians' => $technicians['data'],
            'site_managers' => $site_managers['data']->pluck('manager'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePatrolScheduleRequest $request, $uuid)
    {
        $request->merge([
            'patrol_schedule_uuid' => $uuid,
        ]);

        if ($request->patrol_type_id == 1) {
            $results = app('EditPatrolScheduleService')->execute($request->all());
        } else {
            $results = app('EditPatrolScheduleComplaintService')->execute($request->all());
        }

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
            'pagination' => $results['pagination'] ?? []
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($uuid, DeletePatrolScheduleRequest $request)
    {
        $request->merge([
            'patrol_schedule_uuid' => $uuid,
        ]);

        $results = app('DeletePatrolScheduleService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
            'pagination' => $results['pagination'] ?? []
        ], 200);
    }

    /**
     * Display a listing of the resource in datatable formats.
     *
     * @return \Illuminate\Http\Response
     */
    public function grid(GetPatrolScheduleRequest $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'search_param' => $request->search['value'],
            'sort_by' => 'created_at',
            'sort_type' => 'desc',
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
            'null_datetime' => true,
            'patrol_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                'filter_type' => $request->filter_type,
                'day_filter' => $request->patrol_date_range,
                'month_filter' => $request->month,
                'year_filter' => $request->year,
            ]),
            'assigned_security_uuid' => $request->security_uuid,
            'with' => ['site', 'manager', 'patrolType', 'patrolScheduleAreas.area', 'patrolScheduleAreas.securityOnAreaPatrol.security'],
        ]);

        $data = app('GetPatrolScheduleService')->execute($request->all());
        
        return datatables($data['data'])->skipPaging()
            ->with([
                "recordsTotal" => $data['pagination']['total_data'],
                "recordsFiltered" => $data['pagination']['total_data'],
            ])
            ->rawColumns(['action','site','schedule_date','status','patrol_type','areas','securities','manager'])
            ->addColumn('areas', function ($row) {
                $string = '';
                $areas = $row->patrolScheduleAreas->pluck('area')->filter();
                if ($areas->count() > 4) {
                    $string = $areas->count() . ' area';
                } else {
                    foreach ($areas as $dt) {
                        $string .= '- ' . $dt->name ."<br>";
                    }
                }
                return $string;
            })
            ->addColumn('securities', function ($row) {
                $string = '';
                $securities = $row->patrolScheduleAreas->flatMap(function($area) {
                    return $area->securityOnAreaPatrol->pluck('security');
                })->unique('id');
                
                if ($securities->count() > 4) {
                    $string = $securities->count() . ' security';
                } else {
                    if ($securities->count() > 0) {
                        foreach ($securities as $dt) {
                            $string .= '- ' . $dt->name ."<br>";
                        }
                    } else {
                        $string = '-';
                    }
                }
                return $string;
            })
            ->addColumn('action', function ($row) {
                $action = [];
                if (have_permission('patrol_schedule_view') and in_array($row->status,[2,5,3])) {
                    array_push($action, "<a href='".route('security.patrol-area-detail.list', [$row->uuid])."' target='_blank' class='dropdown-item'>Detail</a>");
                }
                // if (have_permission('patrol_schedule_approve_or_reject') and in_array($row->status,[3])) {
                //     array_push($action, "<a href='".route('security.patrol-schedule.approval', [$row->uuid])."' class='dropdown-item'>Approval</a>");
                // }
                if (have_permission('patrol_schedule_edit') and in_array($row->status,[1,4])) {
                    array_push($action, "<a href='".route('security.patrol-schedule.edit', [$row->uuid])."' class='dropdown-item'>Edit</a>");
                }
                if (have_permission('patrol_schedule_delete') and in_array($row->status,[1,2])) {
                    array_push($action, "<button value='$row->uuid' data-version='$row->version' class='delete dropdown-item'>Delete</button>");
                }
                return generate_action_button($action);
            })
            ->addColumn('site', function ($row) {
                return $row->site?->name ?? '-';
            })
            ->addColumn('patrol_type', function ($row) {
                return $row->patrolType?->name ?? '-';
            })
            ->addColumn('manager', function ($row) {
                return $row->manager?->name ?? '-';
            })
            ->editColumn('status', function ($row) {
                return "<div class='well'><b>".$row->patrol_status."</b></div>";
            })
            ->addColumn('schedule_date', function ($row) {
                return $row->schedule_date ?? '-';
            })
            ->addColumn('is_date_passed_by', function ($row) {
                return (Carbon::parse($row->datetime)->addDay(1) < now() and $row->status == 2) ? 1 : 0;
            })
            ->toJson();
    }

    public function approval($uuid)
    {
        if (have_permission('patrol_schedule_approve_or_reject')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/security/patrol-schedule','name'=>'Jadwal Patroli'],
                ['link' => "/security/patrol-schedule/$uuid/approval",'name'=>'Approval']
            ];

            $patrol_schedule = app('GetPatrolScheduleService')->execute([
                'patrol_schedule_uuid' => $uuid,
                'with' => ['site', 'patrolType', 'manager', 'patrolScheduleAreas.area', 'patrolScheduleAreas.securityOnAreaPatrol.security', 'patrolScheduleAreas.patrolScheduleAreaReports.checkUpItem', 'patrolScheduleAreas.patrolScheduleAreaReports.patrolScheduleAreaReportImages.photo', 'patrolScheduleAreas.patrolScheduleAreaComplaintInformation']
            ]);

            if (empty($patrol_schedule['data']) or $patrol_schedule['data'] == null) {
                return view('errors.404');
            }

            return view('security.patrol.patrol_schedule.approval', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'patrol_schedule' => $patrol_schedule['data']
            ]);
        }
        return view('errors.403');
    }

    public function approveOrReject(Request $request, $uuid)
    {
        if (have_permission('patrol_schedule_approve_or_reject')) {
            $request->merge([
                'patrol_schedule_uuid' => $uuid,
                'is_approved' => $request->input('is_approved'),
                'manager_uuid' => auth()->user()->uuid
            ]);

            $result = app('ApproveOrRejectPatrolScheduleService')->execute($request->all());

            $alert = (isset($result['error'])) ? 'danger' : 'success';
            if ($result['error'] != null) {
                if ($result['response_code'] == 422) {
                    $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                    throw $error;
                } else {
                    return redirect()->back()->withInput()->with( $alert , $result['message'] );
                }
            }
            return redirect('/security/patrol-schedule')->with( $alert ,$result['message'] );
        }
        return view('errors.403');
    }

    public function getDeleteCountByDateRange(Request $request)
    {
        if (have_permission('patrol_schedule_edit')) {
            $service = app('DeletePatrolScheduleByDateRange');
            $result = $service->getDeleteCount($request->all());

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result['data']
            ], 200);
        }
        return view('errors.403');
    }

    /**
    * Remove the specified resource from storage by date range.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
    public function deleteByDateRange(DeletePatrolScheduleRequest $request)
    {
        if (have_permission('patrol_schedule_edit')) {
            $result = app('DeletePatrolScheduleByDateRange')->execute($request->all());

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);
        }
        return view('errors.403');
    }
    
    public function downloadListPatrolPDF (Request $req) {
        $req->merge([
            'search_param' => $req->search['value'] ?? null,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'sort_by' => 'datetime',
            'sort_type' => 'asc',
            'patrol_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                'filter_type' => $req->filter_type,
                'day_filter' => $req->patrol_date_range,
                'month_filter' => $req->month,
                'year_filter' => $req->year,
            ])
        ]);

        if (isset($req->site_uuid)) {
            $site = app('GetSite')->execute([
                'site_uuid' => $req->site_uuid
            ])['data'];
        }

        $data = app('GetPatrolScheduleService')->execute($req->all(), true)['data'];
        $patrol_schedule = collect($data);
        $total_schedule = $patrol_schedule->where('patrol_type_id',1)->count();
        $total_schedule_pending = $patrol_schedule->where('patrol_type_id',1)->where('status',4)->count();
        $total_schedule_finish = $patrol_schedule->where('patrol_type_id',1)->where('status',5)->count();
        $total_schedule_reject = $patrol_schedule->where('patrol_type_id',1)->where('status',6)->count();
        $total_complaint = $patrol_schedule->where('patrol_type_id',2)->count();
        $total_complaint_pending = $patrol_schedule->where('patrol_type_id',2)->where('status',4)->count();
        $total_complaint_finish = $patrol_schedule->where('patrol_type_id',2)->where('status',5)->count();
        $total_complaint_reject = $patrol_schedule->where('patrol_type_id',2)->where('status',6)->count();

        // return view('pdf.patrol_schedule.daily_site_report', ['data' => $data['data']]);
        $pdf = PDF::loadView('pdf.security.list_patrol_report', [
            'data' => $data,
            'site' => $site ?? null,
            'total_schedule' => $total_schedule,
            'total_schedule_pending' => $total_schedule_pending,
            'total_schedule_finish' => $total_schedule_finish,
            'total_schedule_reject' => $total_schedule_reject,
            'total_complaint' => $total_complaint,
            'total_complaint_pending' => $total_complaint_pending,
            'total_complaint_finish' => $total_complaint_finish,
            'total_complaint_reject' => $total_complaint_reject,
            'patrol_date_range' => explode(' to ', $req->patrol_date_range)
        ]);

        return $pdf->stream("patrol-report.pdf");
    }
}
