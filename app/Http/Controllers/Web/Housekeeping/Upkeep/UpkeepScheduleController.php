<?php

namespace App\Http\Controllers\Web\Housekeeping\Upkeep;

use App\Helpers\DateTime;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Housekeeping\UpkeepSchedule\DeleteUpkeepScheduleRequest;
use App\Http\Requests\Web\Housekeeping\UpkeepSchedule\DeleteUpkeepScheduleByDateRangeRequest;
use App\Http\Requests\Web\Housekeeping\UpkeepSchedule\GetUpkeepScheduleRequest;
use App\Http\Requests\Web\Housekeeping\UpkeepSchedule\StoreUpkeepScheduleRequest;
use App\Http\Requests\Web\Housekeeping\UpkeepSchedule\UpdateUpkeepScheduleRequest;
use App\Models\Site;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class UpkeepScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(GetUpkeepScheduleRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/housekeeping/upkeep-schedule', 'name' => 'Jadwal Upkeep']
        ];

        $site_filter = app('GetSite')->execute([
            'site_id_in' => Auth::user()->arrayOfSiteAccess()
        ]);

        $upkeep_type_filter = app('GetUpkeepTypeService')->execute([]);
        $upkeep_schedule_status_filter = [
            1 => "Baru",
            2 => "Berjalan",
            3 => "Approval",
            4 => "Tunda",
            5 => "Selesai"
        ];

        return view('housekeeping.upkeep.upkeep_schedule.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'months' => DateTime::getArrayOfMonths(),
            'site_filter' => $site_filter['data'],
            'upkeep_type_filter' => $upkeep_type_filter['data'],
            'upkeep_schedule_status_filter' => $upkeep_schedule_status_filter
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(StoreUpkeepScheduleRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/housekeeping/upkeep-schedule', 'name' => 'Jadwal Upkeep'],
            ['link' => '/housekeeping/upkeep-schedule/create', 'name' => 'Create']
        ];

        $site = app('GetSite')->execute([
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
        ]);

        $upkeep_recurence_type = app('GetUpkeepRecurrenceTypeService')->execute([]);

        return view('housekeeping.upkeep.upkeep_schedule.create', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'sites' => $site['data'],
            'upkeep_recurence_type' => $upkeep_recurence_type['data'],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreUpkeepScheduleRequest $request)
    {
        $request->merge([
            'manager_uuid' => isset($request->manager_uuid) && $request->manager_uuid != '' ? $request->manager_uuid : Auth::user()->uuid,
        ]);

        if ($request->upkeep_type_id == 1) {
            $results = app('CreateRecurringUpkeepScheduleService')->execute($request->all());
        } else {
            $results = app('CreateComplaintUpkeepScheduleService')->execute($request->all());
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
    public function show($uuid, GetUpkeepScheduleRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/housekeeping/upkeep-schedule', 'name' => 'Jadwal Upkeep'],
            ['link' => "/housekeeping/upkeep-schedule/$uuid", 'name' => 'Detail']
        ];

        $upkeep_schedule = app('GetUpkeepScheduleService')->execute([
            'upkeep_schedule_uuid' => $uuid,
        ]);

        if (empty($upkeep_schedule['data'])) {
            return view('errors.404');
        }

        return view('housekeeping.upkeep.upkeep_schedule.show', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'upkeep_schedule' => $upkeep_schedule['data'],
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit( $uuid, UpdateUpkeepScheduleRequest $request)
    {
        $breadcrumb = [
            ['link' => '/', 'name' => 'Dashboard'],
            ['link' => '/housekeeping/upkeep-schedule', 'name' => 'Jadwal Upkeep'],
            ['link' => "/housekeeping/upkeep-schedule/$uuid/edit", 'name' => 'Edit']
        ];

        $upkeep_schedule = app('GetUpkeepScheduleService')->execute([
            'upkeep_schedule_uuid' => $uuid
        ]);

        if (empty($upkeep_schedule['data'])) {
            return view('errors.404');
        }

        $site = app('GetSite')->execute([
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
        ]);

        $site_managers = app('GetHSKSiteManagerService')->execute([
            'site_uuid' => $upkeep_schedule['data']->site->uuid,
        ]);
        
        $technicians = app('GetAvailableHousekeepingService')->execute([
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
        ]);

        $upkeep_recurence_type = app('GetUpkeepRecurrenceTypeService')->execute([]);

        return view('housekeeping.upkeep.upkeep_schedule.edit', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'sites' => $site['data'],
            'upkeep_schedule' => $upkeep_schedule['data'],
            'upkeep_recurence_type' => $upkeep_recurence_type['data'],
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
    public function update(UpdateUpkeepScheduleRequest $request, $uuid)
    {
        $request->merge([
            'upkeep_schedule_uuid' => $uuid,
        ]);

        if ($request->upkeep_type_id == 1) {
            $results = app('EditUpkeepScheduleService')->execute($request->all());
        } else {
            $results = app('EditUpkeepScheduleComplaintService')->execute($request->all());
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
    public function destroy($uuid, DeleteUpkeepScheduleRequest $request)
    {
        $request->merge([
            'upkeep_schedule_uuid' => $uuid,
        ]);

        $results = app('DeleteUpkeepScheduleService')->execute($request->all());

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
    public function grid(GetUpkeepScheduleRequest $request)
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
            'upkeep_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                'filter_type' => $request->filter_type,
                'day_filter' => $request->upkeep_date_range,
                'month_filter' => $request->month,
                'year_filter' => $request->year,
            ]),
            'housekeeping_uuid' => $request->housekeeping_uuid,
            'with' => ['site', 'manager', 'upkeepType', 'upkeepScheduleAreas.area', 'upkeepScheduleAreas.housekeepingOnAreaUpkeep.housekeeping'],
        ]);

        $data = app('GetUpkeepScheduleService')->execute($request->all());
        
        return datatables($data['data'])->skipPaging()
            ->with([
                "recordsTotal" => $data['pagination']['total_data'],
                "recordsFiltered" => $data['pagination']['total_data'],
            ])
            ->rawColumns(['action','site','schedule_date','status','upkeep_type','areas','housekeepings','manager'])
            ->addColumn('areas', function ($row) {
                $string = '';
                $areas = $row->upkeepScheduleAreas->pluck('area')->filter();
                if ($areas->count() > 4) {
                    $string = $areas->count() . ' area';
                } else {
                    foreach ($areas as $dt) {
                        $string .= '- ' . $dt->name ."<br>";
                    }
                }
                return $string;
            })
            ->addColumn('housekeepings', function ($row) {
                $string = '';
                $housekeepings = $row->upkeepScheduleAreas->flatMap(function($area) {
                    return $area->housekeepingOnAreaUpkeep->pluck('housekeeping');
                })->unique('id');
                
                if ($housekeepings->count() > 4) {
                    $string = $housekeepings->count() . ' housekeeping';
                } else {
                    if ($housekeepings->count() > 0) {
                        foreach ($housekeepings as $dt) {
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
                if (have_permission('upkeep_schedule_view') and in_array($row->status,[2,5,3])) {
                    array_push($action, "<a href='".route('housekeeping.upkeep-area-detail.list', [$row->uuid])."' target='_blank' class='dropdown-item'>Detail</a>");
                }
                // if (have_permission('upkeep_schedule_approve_or_reject') and in_array($row->status,[3])) {
                //     array_push($action, "<a href='".route('housekeeping.upkeep-schedule.approval', [$row->uuid])."' class='dropdown-item'>Approval</a>");
                // }
                if (have_permission('upkeep_schedule_edit') and in_array($row->status,[1,4])) {
                    array_push($action, "<a href='".route('housekeeping.upkeep-schedule.edit', [$row->uuid])."' class='dropdown-item'>Edit</a>");
                }
                if (have_permission('upkeep_schedule_delete') and in_array($row->status,[1])) {
                    array_push($action, "<button value='$row->uuid' data-version='$row->version' class='delete dropdown-item'>Delete</button>");
                }
                return generate_action_button($action);
            })
            ->addColumn('site', function ($row) {
                return $row->site?->name ?? '-';
            })
            ->addColumn('upkeep_type', function ($row) {
                return $row->upkeepType?->name ?? '-';
            })
            ->addColumn('manager', function ($row) {
                return $row->manager?->name ?? '-';
            })
            ->editColumn('status', function ($row) {
                return "<div class='well'><b>".$row->upkeep_status."</b></div>";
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
        if (have_permission('upkeep_schedule_approve_or_reject')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/housekeeping/upkeep-schedule','name'=>'Jadwal Upkeep'],
                ['link' => "/housekeeping/upkeep-schedule/$uuid/approval",'name'=>'Approval']
            ];

            $upkeep_schedule = app('GetUpkeepScheduleService')->execute([
                'upkeep_schedule_uuid' => $uuid,
                'with' => ['site', 'upkeepType', 'manager', 'upkeepScheduleAreas.area', 'upkeepScheduleAreas.housekeepingOnAreaUpkeep.housekeeping', 'upkeepScheduleAreas.upkeepScheduleAreaReports.checkUpItem', 'upkeepScheduleAreas.upkeepScheduleAreaReports.upkeepScheduleAreaReportImages.photo', 'upkeepScheduleAreas.upkeepScheduleAreaComplaintInformation']
            ]);

            if (empty($upkeep_schedule['data']) or $upkeep_schedule['data'] == null) {
                return view('errors.404');
            }

            return view('housekeeping.upkeep.upkeep_schedule.approval', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'upkeep_schedule' => $upkeep_schedule['data']
            ]);
        }
        return view('errors.403');
    }

    public function approveOrReject(Request $request, $uuid)
    {
        if (have_permission('upkeep_schedule_approve_or_reject')) {
            $request->merge([
                'upkeep_schedule_uuid' => $uuid,
                'is_approved' => $request->input('is_approved'),
                'manager_uuid' => auth()->user()->uuid
            ]);

            $result = app('ApproveOrRejectUpkeepScheduleService')->execute($request->all());

            $alert = (isset($result['error'])) ? 'danger' : 'success';
            if ($result['error'] != null) {
                if ($result['response_code'] == 422) {
                    $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                    throw $error;
                } else {
                    return redirect()->back()->withInput()->with( $alert , $result['message'] );
                }
            }
            return redirect('/housekeeping/upkeep-schedule')->with( $alert ,$result['message'] );
        }
        return view('errors.403');
    }

    public function getDeleteCountByDateRange(Request $request)
    {
        if (have_permission('upkeep_schedule_edit')) {
            $service = app('DeleteUpkeepScheduleByDateRange');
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
    public function deleteByDateRange(DeleteUpkeepScheduleByDateRangeRequest $request)
    {
        if (have_permission('upkeep_schedule_edit')) {
            $result = app('DeleteUpkeepScheduleByDateRange')->execute($request->all());

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);
        }
        return view('errors.403');
    }
    
    public function downloadListUpkeepPDF (Request $req) {
        $req->merge([
            'search_param' => $req->search['value'] ?? null,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'sort_by' => 'datetime',
            'sort_type' => 'asc',
            'upkeep_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                'filter_type' => $req->filter_type,
                'day_filter' => $req->upkeep_date_range,
                'month_filter' => $req->month,
                'year_filter' => $req->year,
            ])
        ]);

        if (isset($req->site_uuid)) {
            $site = app('GetSite')->execute([
                'site_uuid' => $req->site_uuid
            ])['data'];
        }

        $data = app('GetUpkeepScheduleService')->execute($req->all(), true)['data'];
        $upkeep_schedule = collect($data);
        $total_schedule = $upkeep_schedule->where('upkeep_type_id',1)->count();
        $total_schedule_pending = $upkeep_schedule->where('upkeep_type_id',1)->where('status',4)->count();
        $total_schedule_finish = $upkeep_schedule->where('upkeep_type_id',1)->where('status',5)->count();
        $total_schedule_reject = $upkeep_schedule->where('upkeep_type_id',1)->where('status',6)->count();
        $total_complaint = $upkeep_schedule->where('upkeep_type_id',2)->count();
        $total_complaint_pending = $upkeep_schedule->where('upkeep_type_id',2)->where('status',4)->count();
        $total_complaint_finish = $upkeep_schedule->where('upkeep_type_id',2)->where('status',5)->count();
        $total_complaint_reject = $upkeep_schedule->where('upkeep_type_id',2)->where('status',6)->count();

        // return view('pdf.upkeep_schedule.daily_site_report', ['data' => $data['data']]);
        $pdf = PDF::loadView('pdf.housekeeping.list_upkeep_report', [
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
            'upkeep_date_range' => explode(' to ', $req->upkeep_date_range)
        ]);

        return $pdf->stream("upkeep-report.pdf");
    }
}

