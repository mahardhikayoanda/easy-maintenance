<?php

namespace App\Http\Controllers\Web\Housekeeping\Complaint;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\DateTime;
use App\Http\Requests\Web\Housekeeping\Incident\HSKIncidentReportProceedToManagerRequest;

class HousekeepingComplaintController extends Controller
{
    public function index()
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/housekeeping/complaint','name'=>'Complaint'],
        ];

        $site_filter = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        return view('housekeeping.complaint.index',
            [
                'breadcrumb' => breadcrumb($breadcrumb),
                'months' => DateTime::getArrayOfMonths(),
                'site_filter' => $site_filter['data']
            ]
        );
    }

    public function create()
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/housekeeping/complaint','name'=>'Complaint'],
            ['link' => '/housekeeping/complaint/create','name'=>'Create'],
        ];

        $sites = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        return view('housekeeping.complaint.create', [
            'sites' => $sites['data'],
            'breadcrumb' => breadcrumb($breadcrumb),
        ]);
    }

    public function store(Request $request)
    {
        $result = app('StoreHSKComplaintService')->execute($request->all());

        $alert = (isset($result['error'])) ? 'danger' : 'success';

        if ($result['error'] != null) {
            if ($result['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                throw $error;
            } else {
                return redirect()->back()->withInput()->with($alert, $result['message']);
            }
        }
        return redirect()->back()->with($alert, $result['message']);
    }

    public function show($uuid)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/housekeeping/complaint','name'=>'Complaint'],
            ['link' => '/housekeeping/complaint/'.$uuid,'name'=>'Detail'],
        ];

        $complaint = app('GetHSKComplaintService')->execute([
            'complaint_uuid' => $uuid,
            'with' => ['site', 'areaLocation', 'area', 'image', 'status', 'manager'],
        ])['data'];

        if (empty($complaint)) {
            return view('errors.404');
        }

        return view('housekeeping.complaint.show', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'complaint' => $complaint,
        ]);
    }

    public function edit($uuid)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/housekeeping/complaint','name'=>'Complaint'],
            ['link' => '/housekeeping/complaint/'.$uuid.'/edit','name'=>'Edit'],
        ];

        $complaint = app('GetHSKComplaintService')->execute([
            'complaint_uuid' => $uuid,
            'with' => ['site', 'areaLocation', 'area'],
        ])['data'];

        if (empty($complaint)) {
            return view('errors.404');
        }

        $sites = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        $area_locations = app('GetHSKAreaLocationService')->execute([
            'site_uuid' => $complaint->areaLocation->site->uuid,
            'with_pagination' => false,
        ]);

        $areas = app('GetHSKAreaService')->execute([
            'area_location_uuid' => $complaint->areaLocation->uuid,
            'with_pagination' => false,
        ]);

        return view('housekeeping.complaint.edit',
            [
                'breadcrumb' => breadcrumb($breadcrumb),
                'complaint' => $complaint,
                'sites' => $sites['data'],
                'area_locations' => $area_locations['data'],
                'areas' => $areas['data'],
            ]
        );
    }

    public function update(Request $request, $uuid)
    {
        $result = app('UpdateHSKComplaintService')->execute($request->all());

        $alert = (isset($result['error'])) ? 'danger' : 'success';
        if ($result['error'] != null) {
            if ($result['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                throw $error;
            } else {
                return redirect()->back()->withInput()->with($alert, $result['message']);
            }
        }
        return redirect()->back()->with($alert, $result['message']);
    }

    public function grid(Request $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'sort_type' => 'desc',
            'search_param' => $request->search['value'] ?? null,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'complaint_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                'filter_type' => $request->filter_type,
                'day_filter' => $request->complaint_date_range,
                'month_filter' => $request->month,
                'year_filter' => $request->year,
            ]),
            'with' => ['site', 'status', 'source'],
        ]);

        $data = app('GetHSKComplaintService')->execute($request->all());

        return datatables($data['data'])->skipPaging()
            ->with([
                'recordsTotal' => $data['pagination']['total_data'],
                'recordsFiltered' => $data['pagination']['total_data'],
            ])
            ->rawColumns(['action','status','applicant_info'])
            ->addColumn('action', function ($row) {
                $action = [];
                if (have_permission('housekeeping_complaint_view')) {
                    array_push($action, "<a href='".route('housekeeping.complaint.show', [$row->uuid])."' class='dropdown-item'>View</a>");
                }
                // if (have_permission('housekeeping_complaint_proceed_to_manager') and $row->status == 1) {
                //     array_push($action, "<a href='".route('housekeeping.complaint.proceed-to-manager.form', [$row->uuid])."' class='dropdown-item'>Proceed To Manager</a>");
                // }
                // if (have_permission('housekeeping_complaint_accept_and_reject') and $row->status == 2) {
                //     array_push($action, "<a href='".route('housekeeping.complaint.accept-or-reject.form', [$row->uuid, 'type' => 'accept'])."' class='dropdown-item'>Accept</a>");
                //     array_push($action, "<a href='".route('housekeeping.complaint.accept-or-reject.form', [$row->uuid, 'type' => 'reject'])."' class='dropdown-item'>Reject</a>");
                // }
                if (have_permission('housekeeping_complaint_update') and $row->status == 1) {
                    array_push($action, "<a href='".route('housekeeping.complaint.edit', [$row->uuid])."' class='dropdown-item'>Edit</a>");
                }
                if (have_permission('housekeeping_complaint_delete')) {
                    array_push($action, "<button value='".$row->uuid."' class='dropdown-item delete'>Delete</button>");
                }
                return generate_action_button($action);
            })
            ->addColumn('applicant_info', function ($row) {
                return $row->applicant_name . "<br>" . $row->applicant_phone_number;
            })
            ->addColumn('manager_name', function ($row) {
                return $row->manager->name ?? '-';
            })
            ->toJson();
    }

    public function destroy(Request $request, $uuid)
    {
        if (have_permission('housekeeping_complaint_delete')) {
            DB::beginTransaction();
            try {
                $complaint = app('GetHSKComplaintService')->execute([
                    'complaint_uuid' => $uuid,
                ])['data'];

                if (empty($complaint)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Not found'
                    ], 404);
                }

                app('DeleteHSKComplaintService')->execute(['complaint_uuid' => $uuid], true);
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Complaint successfully deleted'
                ], 200);
            } catch (\Exception $ex) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => $ex->getMessage()
                ], 500);
            }
        }
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 403);
    }

    public function proceedToManagerForm(Request $request, $uuid)
    {
        if (have_permission('housekeeping_complaint_proceed_to_manager')) {
            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/housekeeping/complaint', 'name' => 'Complaint'],
                ['link' => "/housekeeping/complaint/proceed-to-manager/$uuid", 'name' => 'Proceed To Manager']
            ];
            $complaint = app('GetHSKComplaintService')->execute([
                'complaint_uuid' => $uuid,
                'with' => ['site', 'areaLocation', 'area', 'image', 'status', 'manager'],
            ])['data'];

            if (empty($complaint)) {
                return view('errors.404');
            }

            return view('housekeeping.complaint.status_update.proceed_to_manager', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'complaint' => $complaint,
            ]);
        }
        return view('errors.403');
    }

    public function proceedToManager(HSKIncidentReportProceedToManagerRequest $request, $uuid)
    {
        if (have_permission('housekeeping_complaint_proceed_to_manager')) {
            $result = app('UpdateHSKComplaintService')->execute([
                'complaint_uuid' => $uuid,
                'manager_uuid' => $request->manager_uuid,
                'status' => 2
            ]);

            $alert = (isset($result['error'])) ? 'danger' : 'success';
            if ($result['error'] != null) {
                if ($result['response_code'] == 422) {
                    $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                    throw $error;
                } else {
                    return redirect()->back()->withInput()->with($alert, $result['message']);
                }
            }
            return redirect("/housekeeping/complaint/$uuid")->with($alert, $result['message']);
        }
        return view('errors.403');
    }

    public function acceptOrRejectComplaintForm(Request $request, $uuid)
    {
        if (have_permission('housekeeping_complaint_accept_and_reject') and isset($request->type)) {
            $complaint = app('GetHSKComplaintService')->execute([
                'complaint_uuid' => $uuid,
                'with' => ['site', 'areaLocation', 'area', 'image', 'status', 'manager'],
            ])['data'];

            if (empty($complaint)) {
                return view('errors.404');
            }

            if ($request->type == 'accept') {
                $breadcrumb = [
                    ['link' => '/', 'name' => 'Dashboard'],
                    ['link' => '/housekeeping/complaint', 'name' => 'Complaint'],
                    ['link' => "/housekeeping/complaint/accept-or-reject/$uuid?type=accept", 'name' => 'Accept Complaint']
                ];

                return view('housekeeping.complaint.status_update.accept', [
                    'breadcrumb' => breadcrumb($breadcrumb),
                    'complaint' => $complaint,
                ]);

            } elseif ($request->type == 'reject') {
                $breadcrumb = [
                    ['link' => '/', 'name' => 'Dashboard'],
                    ['link' => '/housekeeping/complaint', 'name' => 'Complaint'],
                    ['link' => "/housekeeping/complaint/accept-or-reject/$uuid?type=reject", 'name' => 'Reject Complaint']
                ];

                return view('housekeeping.complaint.status_update.reject', [
                    'breadcrumb' => breadcrumb($breadcrumb),
                    'complaint' => $complaint,
                ]);
            }
        }
        return view('errors.403');
    }

    public function acceptComplaint(Request $request, $uuid)
    {
        if (have_permission('housekeeping_complaint_accept_and_reject')) {
            $complaint = app('GetHSKComplaintService')->execute([
                'complaint_uuid' => $uuid,
                'with' => ['site', 'areaLocation', 'area', 'image', 'status', 'manager'],
            ])['data'];

            if (empty($complaint)) {
                return view('errors.404');
            }

            // Create upkeep schedule for housekeeping complaint
            $result = app('CreateComplaintUpkeepScheduleService')->execute([
                'site_uuid' => $complaint->areaLocation->site->uuid,
                'manager_uuid' => auth()->user()->uuid,
                'datetime' => $request->datetime,
                'area_locations' => [
                    [
                        'uuid' => $complaint->areaLocation->uuid,
                        'area_housekeeping' => [
                            [
                                'area_uuid' => $complaint->area->uuid,
                                'problem_note' => $request->problem_note,
                                'other_information' => $request->other_information,
                                'photo' => implode(',', $complaint->image->pluck('uuid')->toArray()),
                                'securities' => implode(',', $request->technicians ?? [])
                            ]
                        ]
                    ]
                ]
            ]);
            
            $upkeep_schedule_uuid = $result['data']->uuid;
            $complaint_update = app('UpdateHSKComplaintService')->execute([
                'complaint_uuid' => $uuid,
                'upkeep_schedule_uuid' => $upkeep_schedule_uuid,
                "manager_id" => auth()->user()->id,
                'accepted_at' => now()->format('U'),
                'status' => 3
            ]);

            return redirect("/housekeeping/upkeep-schedule/$upkeep_schedule_uuid")->with('success', 'Complaint successfully accepted');
        }
        return view('errors.403');
    }

    public function rejectComplaint(Request $request, $uuid)
    {
        if (have_permission('housekeeping_complaint_accept_and_reject')) {
            $complaint = app('GetHSKComplaintService')->execute([
                'complaint_uuid' => $uuid,
            ])['data'];

            if (empty($complaint)) {
                return view('errors.404');
            }

            $result = app('UpdateHSKComplaintService')->execute([
                'complaint_uuid' => $uuid,
                "manager_id" => auth()->user()->id,
                'rejected_at' => now()->format('U'),
                "reject_reason" => $request->reject_reason,
                'status' => 4
            ]);

            return redirect('/housekeeping/complaint')->with('success', 'Complaint successfully rejected');
        }
        return view('errors.403');
    }
}


