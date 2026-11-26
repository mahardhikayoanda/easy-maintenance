<?php

namespace App\Http\Controllers;

use App\Helpers\DateTime;
use App\Http\Requests\Api\MaintenanceSchedule\DeleteMaintenanceScheduleByDateRangeRequest;
use App\Models\MaintenanceSchedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class MaintenanceScheduleController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index () {
        if (have_permission('jadwal_maintenance_view')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/maintenance-schedule','name'=>'Maintenance Schedule']
            ];

            $site_filter = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $maintenance_type_filter = app('GetMaintenanceType')->execute([]);
            $asset_category_filter = app('GetAssetCategory')->execute([]);
            $maintenance_schedule_status_filter = [
                1 => "Baru",
                2 => "Berjalan",
                3 => "Approval",
                4 => "Tunda",
                5 => "Selesai"
            ];

            return view('maintenance_schedule.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_filter' => $site_filter['data'],
                'maintenance_type_filter' => $maintenance_type_filter['data'],
                'asset_category_filter' => $asset_category_filter['data'],
                'maintenance_schedule_status_filter' => $maintenance_schedule_status_filter,
                'months' => DateTime::getArrayOfMonths()
            ]);
        }
        return view('errors.403');
    }

    /**
    * Show the form for creating a new resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function create(Request $request)
    {
        if (have_permission('jadwal_maintenance_create')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/maintenance-schedule','name'=>'Maintenance Schedule'],
                ['link' => '/maintenance-schedule/create','name'=>'Create']
            ];

            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $maintenance_recurence_type = app('GetMaintenanceRecurrenceType')->execute([]);

            $site_asset = null;
            if ($request->site_asset_uuid) {
                $site_asset = app('GetSiteAsset')->execute([
                    'site_asset_uuid' => $request->site_asset_uuid,
                ])['data'];
            }

            $technician = null;
            if ($request->site_asset_uuid) {
                $technician = app('GetAvailableTechnician')->execute([
                    'site_uuid' => $request->site_uuid,
                    'site_asset_uuid' => $request->site_asset_uuid,
                ])['data'];
            }

            return view('maintenance_schedule.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site' => $site['data'],
                'site_uuid' => $request->site_uuid,
                'site_asset' => $site_asset,
                'site_asset_uuid' => $request->site_asset_uuid,
                'technician' => $technician,
                'maintenance_recurence_type' => $maintenance_recurence_type['data']
            ]);
        }
        return view('errors.403');
    }

    /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
    public function store(Request $request)
    {
        if (have_permission('jadwal_maintenance_create')) {

            if ($request->maintenance_type_id == 2) {
                $result = app('CreateComplaintMaintenanceSchedule')->execute([
                    'problem_note' => $request->problem_note,
                    'other_information' => $request->other_information,
                    'photo' => isset($request->image_uuid) ? implode(',',$request->image_uuid) : null,
                    'site_uuid' => $request->site_uuid,
                    'manager_uuid' => auth()->user()->uuid,
                    'maintenance_type_id' => 2,
                    // 'site_asset_uuid' => $request->site_assets[0] ?? null,
                    'site_assets' => $request->site_assets,
                    'technicians' => $request->technicians,
                    'datetime' => (int) $request->datetime
                ], true);
            } else {
                $result = app('StoreMaintenanceSchedule')->execute([
                    'site_uuid' => $request->site_uuid,
                    'manager_uuid' => auth()->user()->uuid,
                    'maintenance_type_id' => 1,
                    'site_assets' => $request->site_assets,
                    'technicians' => $request->technicians,
                    'datetime' => (int) $request->datetime
                ]);
            }


            $alert = (isset($result['error'])) ? 'danger' : 'success';

            if ($result['error'] != null) {
                if ($result['response_code'] == 422) {
                    $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                    throw $error;
                } else {
                    return redirect()->back()->withInput()->with( $alert , $result['message'] );
                }
            }

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);
        }
        return view('errors.403');
    }


    /**
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function edit($uuid)
    {
        if (have_permission('jadwal_maintenance_edit')) {
            $maintenance_schedule = app('GetMaintenanceSchedule')->execute([
                'maintenance_schedule_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($maintenance_schedule['data']))
            return view('errors.404');

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/maintenance-schedule','name'=>'Maintenance Schedule'],
                ['link' => "/maintenance-schedule/$uuid/edit",'name'=>'Edit']
            ];

            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $maintenance_recurence_type = app('GetMaintenanceRecurrenceType')->execute([]);

            $technician = app('GetAvailableTechnician')->execute([
                // 'site_asset_uuid' => $maintenance_schedule['data']->maintenanceAsset[0]->siteAsset->uuid,
                'site_uuid' => $maintenance_schedule['data']->site->uuid,
                'absent_datetime' => ($maintenance_schedule['data']->maintenance_type_id == 2) ? DateTime::transformToUnixStartTime(now()->timestamp) : null
            ]);

            return view('maintenance_schedule.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'maintenance_schedule' => $maintenance_schedule['data'],
                'site' => $site['data'],
                'technician' => $technician['data'],
                'maintenance_recurence_type' => $maintenance_recurence_type['data']
            ]);
        }
        return view('errors.403');
    }

    /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function update(Request $request, $uuid)
    {
        if (have_permission('jadwal_maintenance_edit')) {

            $maintenance_schedule = app('GetMaintenanceSchedule')->execute([
                'maintenance_schedule_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($maintenance_schedule['data']))
            return view('errors.404');


            if ($request->maintenance_type_id == 2) {
                $result = app('EditComplaintMaintenanceSchedule')->execute([
                    'maintenance_schedule_uuid' => $uuid,
                    'technician_uuid' => $request->technician_uuid,
                    'problem_note' => $request->problem_note,
                    'photo' => isset($request->image_uuid) ? implode(',', $request->image_uuid) : null,
                    'other_information' => $request->other_information,
                    'datetime' => $request->datetime,
                ]);
            } else {
                $result = app('UpdateMaintenanceSchedule')->execute([
                    'maintenance_schedule_uuid' => $uuid,
                    'technician_uuid' => $request->technician_uuid,
                    'datetime' => $request->datetime,
                ]);
            }


            $alert = (isset($result['error'])) ? 'danger' : 'success';
            if ($result['error'] != null) {
                if ($result['response_code'] == 422) {
                    $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                    throw $error;
                } else {
                    return redirect()->back()->withInput()->with( $alert , $result['message'] );
                }
            }

            return redirect()->back()->with( $alert , $result['message'] );
        }
        return view('errors.403');
    }

    /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function destroy($uuid)
    {
        if (have_permission('jadwal_maintenance_delete')) {
            DB::beginTransaction();
            try {
                $input_dto = [
                    'maintenance_schedule_uuid' => $uuid
                ];

                app('DeleteMaintenanceSchedule')->execute($input_dto,true);
                DB::commit();

                $message = 'AssetSubCategory berhasil dihapus';
                return response()->json([
                    'success' => false,
                    'message' => $message
                ],200);

            }catch (\Exception $ex) {
                DB::rollback();
                $message = $ex->getMessage();
                return response()->json([
                    'success' => false,
                    'message' => $message
                ],500);
            }
        }
        return view('errors.403');
    }

    /**
    * Get count of records to be deleted by date range.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
    public function getDeleteCountByDateRange(Request $request)
    {
        if (have_permission('jadwal_maintenance_delete')) {
            $service = app('DeleteMaintenanceScheduleByDateRange');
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
    public function deleteByDateRange(DeleteMaintenanceScheduleByDateRangeRequest $request)
    {
        if (have_permission('jadwal_maintenance_delete')) {
            $result = app('DeleteMaintenanceScheduleByDateRange')->execute($request->all());

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);
        }
        return view('errors.403');
    }

    /**
    * Display a listing of the resource in datatable formats.
    *
    * @return \Illuminate\Http\Response
    */
    public function grid(Request $request)
    {
        if (have_permission('jadwal_maintenance_view')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value'],
                'sort_by' => 'created_at',
                'sort_type' => 'desc',
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'null_datetime' => true,
                'maintenance_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                    'filter_type' => $request->filter_type,
                    'day_filter' => $request->maintenance_date_range,
                    'month_filter' => $request->month,
                    'year_filter' => $request->year,
                ])
            ]);

            $data = app('GetMaintenanceSchedule')->execute($request->all());

            return datatables($data['data'])->skipPaging()
            ->with([
                "recordsTotal"    => $data['pagination']['total_data'],
                "recordsFiltered" => $data['pagination']['total_data'],
                ])
                ->rawColumns(['action','assets','technicians','maintenance_status'])
                ->addColumn('action', function ($row) {
                    $action = [];
                    // ( (have_permission('jadwal_maintenance_approve_or_reject') and in_array($row->status,[3]))) ? array_push($action, "<a href='".route('maintenance-asset-detail.list', [$row->uuid])."' target='_blank' class='dropdown-item'>Approval</a>") : null;
                    (have_permission('jadwal_maintenance_view_maintenance_asset_detail') and in_array($row->status,[2,5,3])) ? array_push($action, "<a href='".route('maintenance-asset-detail.list', [$row->uuid])."' target='_blank' class='edit dropdown-item'>Detail</a>") : '';
                    (have_permission('jadwal_maintenance_edit') and in_array($row->status,[1,4])) ? array_push($action, "<a href='".route('maintenance-schedule.edit', [$row->uuid])."' class='edit dropdown-item'>Edit</a>") : '';
                    ((have_permission('jadwal_maintenance_delete') and in_array($row->status,[1])) or auth()->user()->userRole->role_id == 1) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                    return generate_action_button($action);
                })
                ->addColumn('is_date_passed_by', function ($row) {
                    return (Carbon::parse($row->datetime)->addDay(1) < now() and $row->status == 2) ? 1 : 0;
                })
                ->addColumn('assets', function ($row) {
                    $string = '';
                    if (( $count = $row->maintenanceAsset->count() ) > 6) {
                        $string = $count . ' asset';
                    } else {
                        foreach ($row->maintenanceAsset as $dt) {
                            $string .= '- ' . $dt->siteAsset->name ."<br>";
                        }
                    }
                    $string .= "<small>(".$row->maintenanceAsset[0]->siteAsset->assetCategory->name.")</small>";
                    $string .= ($row->maintenanceAsset[0]->is_ganti_sparepart ?  "<br><small>(Ganti Sparepart)</small>" : "");
                    return $string;
                })
                ->addColumn('technicians', function ($row) {
                    $string = '';
                    if (( $count = $row->technicianWhoInChargeOfMaintenance->count() ) > 6) {
                        $string = $count . ' teknisi';
                    } else {
                        foreach ($row->technicianWhoInChargeOfMaintenance as $dt) {
                            $string .= '- ' . $dt->technician->name ."<br>";
                        }
                    }
                    return $string;

                })
                ->addColumn('manager', function ($row) {
                    if (isset($row->manager)) {
                        return $row->manager->name;
                    }
                    return User::find($row->created_by)->name;

                })
                ->editColumn('maintenance_status', function ($row) {
                    return "<div class='well'><b>".$row->maintenance_status."</b></div>";
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('Y-m-d H:i:s');
                })
                ->toJson();
            }
            return response()->json([
                'success' => false
            ],403);
        }

        public function downloadPDF (Request $req) {
            $req->merge([
                'with_pagination' => false,
                'search_param' => $req->search['value'] ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'null_datetime' => true,
                'status' => 5,
            ]);

            $data = app('GetMaintenanceSchedule')->execute($req->all());
            // return view('pdf.maintenance_schedule.daily_site_report', ['data' => $data['data']]);
            $pdf = PDF::loadView('pdf.maintenance_schedule.daily_site_report_v3', ['data' => $data['data']]);
            return $pdf->stream("maintenance-report-$req->maintenance_date_range.pdf");
        }

        public function downloadListMaintenancePDF (Request $req) {
            $req->merge([
                'search_param' => $req->search['value'] ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'sort_by' => 'datetime',
                'sort_type' => 'asc',
                'maintenance_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                    'filter_type' => $req->filter_type,
                    'day_filter' => $req->maintenance_date_range,
                    'month_filter' => $req->month,
                    'year_filter' => $req->year,
                ])
            ]);

            if (isset($req->site_uuid)) {
                $site = app('GetSite')->execute([
                    'site_uuid' => $req->site_uuid
                ])['data'];
            }

            $data = app('GetMaintenanceSchedule')->execute($req->all())['data'];
            $maintenance_schedule = collect($data);
            $total_schedule = $maintenance_schedule->where('maintenance_type_id',1)->count();
            $total_schedule_pending = $maintenance_schedule->where('maintenance_type_id',1)->where('status',4)->count();
            $total_schedule_finish = $maintenance_schedule->where('maintenance_type_id',1)->where('status',5)->count();
            $total_complaint = $maintenance_schedule->where('maintenance_type_id',2)->count();
            $total_complaint_pending = $maintenance_schedule->where('maintenance_type_id',2)->where('status',4)->count();
            $total_complaint_finish = $maintenance_schedule->where('maintenance_type_id',2)->where('status',5)->count();

            // return view('pdf.maintenance_schedule.daily_site_report', ['data' => $data['data']]);
            $pdf = PDF::loadView('pdf.maintenance_schedule.list_maintenance_report_multiple', [
                'data' => $data,
                'site' => $site ?? null,
                'total_schedule' => $total_schedule,
                'total_schedule_pending' => $total_schedule_pending,
                'total_schedule_finish' => $total_schedule_finish,
                'total_complaint' => $total_complaint,
                'total_complaint_pending' => $total_complaint_pending,
                'total_complaint_finish' => $total_complaint_finish,
                'maintenance_date_range' => explode(' to ', $req->maintenance_date_range)
            ]);

            return $pdf->stream("maintenance-report.pdf");
        }

    }
