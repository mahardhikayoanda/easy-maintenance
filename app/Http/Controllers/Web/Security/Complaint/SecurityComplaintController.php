<?php

namespace App\Http\Controllers\Web\Security\Complaint;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\DateTime;
use App\Http\Requests\Web\Security\Complaint\GetSecurityComplaintRequest;
use App\Http\Requests\Web\Security\Complaint\StoreSecurityComplaintRequest;
use App\Http\Requests\Web\Security\Complaint\UpdateSecurityComplaintRequest;
use App\Http\Requests\Web\Security\Incident\SCRIncidentReportProceedToManagerRequest;

class SecurityComplaintController extends Controller
{
    public function index(GetSecurityComplaintRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/complaint','name'=>'Complaint'],
        ];

        $site_filter = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        $complaint_status_filter = ["Pending", "Waiting for Approval", "Accept", "Reject"];

        return view('security.complaint.index',
            [
                'breadcrumb' => breadcrumb($breadcrumb),
                'months' => DateTime::getArrayOfMonths(),
                'site_filter' => $site_filter['data'],
                'complaint_status_filter' => $complaint_status_filter,
            ]
        );
    }

    public function create(StoreSecurityComplaintRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/complaint','name'=>'Complaint'],
            ['link' => '/security/complaint/create','name'=>'Create'],
        ];

        $sites = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        return view('security.complaint.create', [
            'sites' => $sites['data'],
            'breadcrumb' => breadcrumb($breadcrumb),
        ]);
    }

    public function store(StoreSecurityComplaintRequest $request)
    {
        $result = app('StoreSCRComplaintService')->execute($request->all());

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

    public function show($uuid, GetSecurityComplaintRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/complaint','name'=>'Complaint'],
            ['link' => '/security/complaint/'.$uuid,'name'=>'Detail'],
        ];

        $complaint = app('GetSCRComplaintService')->execute([
            'complaint_uuid' => $uuid,
            'with' => ['site', 'areaLocation', 'area', 'image', 'status', 'manager'],
        ])['data'];

        if (empty($complaint)) {
            return view('errors.404');
        }

        return view('security.complaint.show', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'complaint' => $complaint,
        ]);
    }

    public function edit($uuid, UpdateSecurityComplaintRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/complaint','name'=>'Complaint'],
            ['link' => '/security/complaint/'.$uuid.'/edit','name'=>'Edit'],
        ];

        $complaint = app('GetSCRComplaintService')->execute([
            'complaint_uuid' => $uuid,
            'with' => ['site', 'areaLocation', 'area'],
        ])['data'];

        if (empty($complaint)) {
            return view('errors.404');
        }

        $sites = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        $area_locations = app('GetSCRAreaLocationService')->execute([
            'site_uuid' => $complaint->areaLocation->site->uuid,
            'with_pagination' => false,
        ]);

        $areas = app('GetSCRAreaService')->execute([
            'area_location_uuid' => $complaint->areaLocation->uuid,
            'with_pagination' => false,
        ]);

        return view('security.complaint.edit',
            [
                'breadcrumb' => breadcrumb($breadcrumb),
                'complaint' => $complaint,
                'sites' => $sites['data'],
                'area_locations' => $area_locations['data'],
                'areas' => $areas['data'],
            ]
        );
    }

    public function update(UpdateSecurityComplaintRequest $request, $uuid)
    {
        $result = app('UpdateSCRComplaintService')->execute($request->all());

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

    public function grid(GetSecurityComplaintRequest $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'sort_type' => 'desc',
            'search_param' => $request->search['value'] ?? null,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'security' => true,
            'complaint_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                'filter_type' => $request->filter_type,
                'day_filter' => $request->complaint_date_range,
                'month_filter' => $request->month,
                'year_filter' => $request->year,
            ]),
            'with' => ['site', 'status', 'source'],
        ]);

        $data = app('GetSCRComplaintService')->execute($request->all());

        return datatables($data['data'])->skipPaging()
            ->with([
                'recordsTotal' => $data['pagination']['total_data'],
                'recordsFiltered' => $data['pagination']['total_data'],
            ])
            ->rawColumns(['action','status','applicant_info'])
            ->addColumn('action', function ($row) {
                $action = [];
                if (have_permission('security_complaint_view')) {
                    array_push($action, "<a href='".route('security.complaint.show', [$row->uuid])."' class='dropdown-item'>View</a>");
                }
                if (have_permission('security_complaint_proceed_to_manager') and $row->status == 1) {
                    array_push($action, "<a href='".route('security.complaint.proceed-to-manager.form', [$row->uuid])."' class='dropdown-item'>Proceed To Manager</a>");
                }
                if (have_permission('security_complaint_accept_and_reject') and $row->status == 2) {
                    array_push($action, "<a href='".route('security.complaint.accept-or-reject.form', [$row->uuid, 'type' => 'accept'])."' class='dropdown-item'>Accept</a>");
                    array_push($action, "<a href='".route('security.complaint.accept-or-reject.form', [$row->uuid, 'type' => 'reject'])."' class='dropdown-item'>Reject</a>");
                }
                if (have_permission('security_complaint_update') and $row->status == 1) {
                    array_push($action, "<a href='".route('security.complaint.edit', [$row->uuid])."' class='dropdown-item'>Edit</a>");
                }
                if (have_permission('security_complaint_delete')) {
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
        if (have_permission('security_complaint_delete')) {
            DB::beginTransaction();
            try {
                $complaint = app('GetSCRComplaintService')->execute([
                    'complaint_uuid' => $uuid,
                ])['data'];

                if (empty($complaint)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Not found'
                    ], 404);
                }

                app('DeleteSCRComplaintService')->execute(['complaint_uuid' => $uuid], true);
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
        if (have_permission('security_complaint_proceed_to_manager')) {
            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/security/complaint', 'name' => 'Complaint'],
                ['link' => "/security/complaint/proceed-to-manager/$uuid", 'name' => 'Proceed To Manager']
            ];
            $complaint = app('GetSCRComplaintService')->execute([
                'complaint_uuid' => $uuid,
                'with' => ['site', 'areaLocation', 'area', 'image', 'status', 'manager'],
            ])['data'];

            if (empty($complaint)) {
                return view('errors.404');
            }

            return view('security.complaint.status_update.proceed_to_manager', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'complaint' => $complaint,
            ]);
        }
        return view('errors.403');
    }

    public function proceedToManager(SCRIncidentReportProceedToManagerRequest $request, $uuid)
    {
        if (have_permission('security_complaint_proceed_to_manager')) {
            $result = app('UpdateSCRComplaintService')->execute([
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
            return redirect("/security/complaint/$uuid")->with($alert, $result['message']);
        }
        return view('errors.403');
    }

    public function acceptOrRejectComplaintForm(Request $request, $uuid)
    {
        if (have_permission('security_complaint_accept_and_reject') and isset($request->type)) {
            $complaint = app('GetSCRComplaintService')->execute([
                'complaint_uuid' => $uuid,
                'with' => ['site', 'areaLocation', 'area', 'image', 'status', 'manager'],
            ])['data'];

            if (empty($complaint)) {
                return view('errors.404');
            }

            if ($request->type == 'accept') {
                $breadcrumb = [
                    ['link' => '/', 'name' => 'Dashboard'],
                    ['link' => '/security/complaint', 'name' => 'Complaint'],
                    ['link' => "/security/complaint/accept-or-reject/$uuid?type=accept", 'name' => 'Accept Complaint']
                ];

                return view('security.complaint.status_update.accept', [
                    'breadcrumb' => breadcrumb($breadcrumb),
                    'complaint' => $complaint,
                ]);

            } elseif ($request->type == 'reject') {
                $breadcrumb = [
                    ['link' => '/', 'name' => 'Dashboard'],
                    ['link' => '/security/complaint', 'name' => 'Complaint'],
                    ['link' => "/security/complaint/accept-or-reject/$uuid?type=reject", 'name' => 'Reject Complaint']
                ];

                return view('security.complaint.status_update.reject', [
                    'breadcrumb' => breadcrumb($breadcrumb),
                    'complaint' => $complaint,
                ]);
            }
        }
        return view('errors.403');
    }

    public function acceptComplaint(Request $request, $uuid)
    {
        if (have_permission('security_complaint_accept_and_reject')) {
            $complaint = app('GetSCRComplaintService')->execute([
                'complaint_uuid' => $uuid,
                'with' => ['site', 'areaLocation', 'area', 'image', 'status', 'manager'],
            ])['data'];

            if (empty($complaint)) {
                return view('errors.404');
            }

            // Create patrol schedule for security complaint
            $result = app('CreateComplaintPatrolScheduleService')->execute([
                'site_uuid' => $complaint->areaLocation->site->uuid,
                'manager_uuid' => auth()->user()->uuid,
                'datetime' => $request->datetime,
                'area_locations' => [
                    [
                        'uuid' => $complaint->areaLocation->uuid,
                        'area_security' => [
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
            
            $patrol_schedule_uuid = $result['data']->uuid;
            $complaint_update = app('UpdateSCRComplaintService')->execute([
                'complaint_uuid' => $uuid,
                'patrol_schedule_uuid' => $patrol_schedule_uuid,
                "manager_id" => auth()->user()->id,
                'accepted_at' => now()->format('U'),
                'status' => 3
            ]);

            return redirect("/security/patrol-schedule/$patrol_schedule_uuid")->with('success', 'Complaint successfully accepted');
        }
        return view('errors.403');
    }

    public function rejectComplaint(Request $request, $uuid)
    {
        if (have_permission('security_complaint_accept_and_reject')) {
            $complaint = app('GetSCRComplaintService')->execute([
                'complaint_uuid' => $uuid,
            ])['data'];

            if (empty($complaint)) {
                return view('errors.404');
            }

            $result = app('UpdateSCRComplaintService')->execute([
                'complaint_uuid' => $uuid,
                "manager_id" => auth()->user()->id,
                'rejected_at' => now()->format('U'),
                "reject_reason" => $request->reject_reason,
                'status' => 4
            ]);

            return redirect('/security/complaint')->with('success', 'Complaint successfully rejected');
        }
        return view('errors.403');
    }
}


