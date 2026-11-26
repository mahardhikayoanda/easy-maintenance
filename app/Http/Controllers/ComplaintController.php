<?php

namespace App\Http\Controllers;

use App\Helpers\DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToArray;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        if (have_permission('complaint_view')) {
            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/complaint', 'name' => 'Complaint']
            ];

            $site_filter = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            return view('complaint.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_filter' => $site_filter['data'],
                'months' => DateTime::getArrayOfMonths()
            ]);
        }
        return view('errors.403');
    }

    public function create(Request $request)
    {
        if (have_permission('complaint_create')) {
            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/complaint', 'name' => 'Complaint'],
                ['link' => '/complaint/create', 'name' => 'Create']
            ];
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            return view('complaint.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'sites' => $site['data'],
            ]);
        }
        return view('errors.403');
    }

    public function store(Request $request)
    {
        if (have_permission('complaint_create')) {
            $result = app('StoreComplaint')->execute([
                'area_uuid' => $request->area_uuid,
                'site_asset_uuid' => $request->site_asset_uuid,
                'applicant_name' => $request->applicant_name,
                'applicant_phone_number' => $request->applicant_phone_number,
                'problem_detail' => $request->problem_detail,
                'special_request' => $request->special_request,
                'datetime' => $request->datetime,
                'complaint_image' => $request->complaint_image,
                'source' => 1,
                'status' => 1
            ]);

            // notifikasi ke manager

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
        return view('errors.403');
    }

    public function show(Request $request, $complaint_uuid)
    {
        if (have_permission('complaint_view')) {
            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/complaint', 'name' => 'Complaint'],
                ['link' => "/complaint/$complaint_uuid", 'name' => 'Detail']
            ];
            $complaint = app('GetComplaint')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'complaint_uuid' => $complaint_uuid
            ]);

            if (empty($complaint['data'])) {
                return view('errors.404');
            }

            return view('complaint.show', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'complaint' => $complaint['data'],
            ]);
        }
        return view('errors.403');
    }

    public function edit(Request $request, $complaint_uuid)
    {
        if (have_permission('complaint_edit')) {
            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/complaint', 'name' => 'Complaint'],
                ['link' => "/complaint/edit/$complaint_uuid", 'name' => 'Edit']
            ];
            $complaint = app('GetComplaint')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'complaint_uuid' => $complaint_uuid
            ]);

            if (empty($complaint['data']) or $complaint['data']->status != 1) {
                return view('errors.404');
            }


            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            return view('complaint.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'complaint' => $complaint['data'],
                'sites' => $site['data']
            ]);
        }
        return view('errors.403');
    }

    public function update(Request $request, $complaint_uuid)
    {
        if (have_permission('complaint_edit')) {
            $result = app('UpdateComplaint')->execute([
                'complaint_uuid' => $complaint_uuid,
                'manager_uuid' => $request->manager_uuid,
                'area_uuid' => $request->area_uuid,
                'site_asset_uuid' => $request->site_asset_uuid,
                'applicant_name' => $request->applicant_name,
                'applicant_phone_number' => $request->applicant_phone_number,
                'problem_detail' => $request->problem_detail,
                'special_request' => $request->special_request,
                'datetime' => $request->datetime,
                'complaint_image' => $request->complaint_image,
            ]);

            // notifikasi ke manager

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
        return view('errors.403');
    }

    public function destroy(Request $request, $complaint_uuid)
    {
        if (have_permission('complaint_delete')) {
            DB::beginTransaction();
            try {
                $input_dto = [
                    'complaint_uuid' => $complaint_uuid
                ];
                $complaint = app('GetComplaint')->execute([
                    'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                    'complaint_uuid' => $complaint_uuid
                ]);

                if (empty($complaint['data'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Not found'
                    ], 404);
                }

                app('DeleteComplaint')->execute($input_dto, true);
                DB::commit();

                $message = 'Complaint berhasil dihapus';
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
            'message' => 'Unauthorized'
        ], 403);
    }

    public function grid(Request $request)
    {
        if (have_permission('complaint_view')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start / $request->length + 1,
                'with_pagination' => true,
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'search_param' => $request->search['value'],
                'complaint_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                    'filter_type' => $request->filter_type,
                    'day_filter' => $request->complaint_date_range,
                    'month_filter' => $request->month,
                    'year_filter' => $request->year,
                ]),
                'sort_type'  => 'desc'
            ]);
            $user = app('GetComplaint')->execute($request->all());
            return datatables($user['data'])->skipPaging()
                ->rawColumns(['applicant_info', 'action'])
                ->with([
                    "recordsTotal"    => $user['pagination']['total_data'],
                    "recordsFiltered" => $user['pagination']['total_data'],
                ])
                ->addColumn('action', function ($row) {
                    $action = [];
                    (have_permission('complaint_view')) ? array_push($action, "<a href='" . route('complaint.show', [$row->uuid]) . "' class='edit dropdown-item'>View</a>") : null;
                    (have_permission('complaint_edit') and $row->status==1) ? array_push($action, "<a href='" . route('complaint.edit', [$row->uuid]) . "' class='edit dropdown-item'>Edit</a>") : null;
                    (have_permission('complaint_delete')) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                    return generate_action_button($action);
                })
                ->addColumn('applicant_info', function ($row) {
                    return $row->applicant_name . "<br>" . $row->applicant_phone_number;
                })
                ->addColumn('manager_name', function ($row) {
                    return $row->manager->name ?? null;
                })
                ->toJson();
        }
        return view('errors.403');
    }


    public function proceedToManagerForm(Request $request, $complaint_uuid)
    {
        if (have_permission('complaint_proceed_to_manager')) {
            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/complaint', 'name' => 'Complaint'],
                ['link' => "/complaint/proceed-to-manager/$complaint_uuid", 'name' => 'Proceed To Manager']
            ];
            $complaint = app('GetComplaint')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'complaint_uuid' => $complaint_uuid
            ]);

            if (empty($complaint['data'])) {
                return view('errors.404');
            }

            return view('complaint.status_update.proceed_to_manager', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'complaint' => $complaint['data'],
            ]);
        }
        return view('errors.403');
    }

    public function proceedToManager(Request $request, $complaint_uuid)
    {
        if (have_permission('complaint_proceed_to_manager')) {
            $result = app('UpdateComplaint')->execute([
                'complaint_uuid' => $complaint_uuid,
                'manager_uuid' => $request->manager_uuid,
                'status' => 2
            ]);


            // notifikasi ke manager

            $alert = (isset($result['error'])) ? 'danger' : 'success';
            if ($result['error'] != null) {
                if ($result['response_code'] == 422) {
                    $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                    throw $error;
                } else {
                    return redirect()->back()->withInput()->with($alert, $result['message']);
                }
            }
            return redirect("complaint/$complaint_uuid")->with($alert, $result['message']);
        }
        return view('errors.403');
    }

    public function acceptOrRejectComplaintForm(Request $request, $complaint_uuid)
    {
        if (have_permission('complaint_accept_and_reject') and isset($request->type)) {
            $complaint = app('GetComplaint')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'complaint_uuid' => $complaint_uuid
            ]);

            if (empty($complaint['data'])) {
                return view('errors.404');
            }

            if ($request->type == 'accept') {
                $breadcrumb = [
                    ['link' => '/', 'name' => 'Dashboard'],
                    ['link' => '/complaint', 'name' => 'Complaint'],
                    ['link' => "/complaint/accept-or-reject/$complaint_uuid?type=accept", 'name' => 'Accept Complaint']
                ];

                return view('complaint.status_update.accept', [
                    'breadcrumb' => breadcrumb($breadcrumb),
                    'complaint' => $complaint['data'],
                ]);

            } elseif ($request->type == 'reject') {
                $breadcrumb = [
                    ['link' => '/', 'name' => 'Dashboard'],
                    ['link' => '/complaint', 'name' => 'Complaint'],
                    ['link' => "/complaint/accept-or-reject/$complaint_uuid?type=reject", 'name' => 'Reject Complaint']
                ];

                return view('complaint.status_update.reject', [
                    'breadcrumb' => breadcrumb($breadcrumb),
                    'complaint' => $complaint['data'],
                ]);
            }
        }
        return view('errors.403');
    }

    public function acceptComplaint(Request $request, $complaint_uuid) {
        if (have_permission('complaint_accept_and_reject')) {
            $complaint = app('GetComplaint')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'complaint_uuid' => $complaint_uuid
            ]);

            if (empty($complaint['data'])) {
                return view('errors.404');
            }
            $complaint = $complaint['data'];

            $result = app('CreateComplaintMaintenanceSchedule')->execute([
                'problem_note' => $request->problem_note,
                'other_information' => $request->other_information,
                'photo' => implode(',',$complaint->image->pluck('uuid')->toArray()),
                'site_uuid' => $complaint->area->site->uuid,
                'manager_uuid' => auth()->user()->uuid,
                'maintenance_type_id' => 2,
                'site_asset_uuid' => $complaint->siteAsset->uuid,
                'technicians' => $request->technicians,
                'datetime' => $request->datetime
            ]);
            $maintenance_schedule_uuid = $result['data']->maintenanceAsset->maintenanceSchedule->uuid;
            $complaint = app('UpdateComplaint')->execute([
                'complaint_uuid' => $complaint_uuid,
                'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
                "manager_id" => auth()->user()->id,
                'accepted_at' => now()->format('U'),
                'status' => 3
            ]);


            return redirect("/maintenance-schedule/$maintenance_schedule_uuid/edit")->with('success','Complaint successfully accepted');
        }
        return view('errors.403');
    }

    public function rejectComplaint(Request $request, $complaint_uuid) {
        if (have_permission('complaint_accept_and_reject')) {

            $complaint = app('GetComplaint')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'complaint_uuid' => $complaint_uuid
            ]);

            if (empty($complaint['data'])) {
                return view('errors.404');
            }

            $complaint = app('UpdateComplaint')->execute([
                'complaint_uuid' => $complaint_uuid,
                "manager_id" => auth()->user()->id,
                'rejected_at' => now()->format('U'),
                "reject_reason" => $request->reject_reason,
                'status' => 4
            ]);

            return redirect('/complaint')->with('success','Complaint successfully rejected');

        }
        return view('errors.403');
    }
}
