<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\DateTime;
class MaintenanceReminderController extends Controller
{
       /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('reminder_view')) {

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/maintenance-reminder','name'=>'Reminder']
            ];

            $site_filter = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            $reminder_type_filter = app('GetReminderType')->execute([]);
            return view('maintenance_reminder.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'reminder_type_filter' => $reminder_type_filter['data'],
                'site_filter' => $site_filter['data'],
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
    public function create()
    {
        if (have_permission('reminder_create')) {

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/maintenance-reminder','name'=>'Reminder'],
                ['link' => '/maintenance-reminder/create','name'=>'Create']
            ];

            $reminder_type = app('GetReminderType')->execute([]);
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            return view('maintenance_reminder.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'reminder_type' => $reminder_type['data'],
                'site' => $site['data']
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
        if (have_permission('reminder_create')) {
            $result = app('StoreMaintenanceReminder')->execute([
                'site_uuid' => $request->site_uuid,
                'site_asset_uuid' => $request->site_asset_uuid,
                'reminder_type_uuid' => $request->reminder_type_uuid,
                'reminder_date' => $request->reminder_date,
                'title' => $request->title,
                'text' => $request->text
            ]);

            $alert = (isset($result['error'])) ? 'danger' : 'success';
          if ($result['error'] != null) {
                if ($result['response_code'] == 422) {
                    $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                    throw $error;
                } else {
                    return redirect()->back()->withInput()->with( $alert , $result['message'] );
                }
            }
            return redirect()->back()->with( $alert ,$result['message'] );
        }
        return view('errors.403');
    }

    /**
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function get(Request $request, $uuid=null)
    {
        if (have_permission('reminder_view')) {

            $site_category = app('GetSiteCategory')->execute([
                'site_category_uuid' => $uuid,
                'search_param' => $request->search_param['term'] ?? null
            ]);
            return $site_category['data'];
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
        if (have_permission('reminder_edit')) {

            $maintenance_reminder = app('GetMaintenanceReminder')->execute([
                'maintenance_reminder_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($maintenance_reminder['data']))
            return view('errors.404');

            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            $site_asset = app('GetSiteAsset')->execute([
                'site_uuid' => $maintenance_reminder['data']->site->uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            $reminder_type = app('GetReminderType')->execute([]);

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/maintenance-reminder','name'=>'Reminder'],
                ['link' => "/maintenance-reminder/$uuid/edit",'name'=>'Edit']
            ];
            return view('maintenance_reminder.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'maintenance_reminder' => $maintenance_reminder['data'],
                'site' => $site['data'],
                'site_asset' => $site_asset['data'],
                'reminder_type' => $reminder_type['data']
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
        if (have_permission('reminder_edit')) {
            $maintenance_reminder = app('GetMaintenanceReminder')->execute([
                'maintenance_reminder_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($maintenance_reminder['data']))
            return view('errors.404');

            $result = app('UpdateMaintenanceReminder')->execute([
                'maintenance_reminder_uuid' => $uuid,
                'site_uuid' => $request->site_uuid,
                'site_asset_uuid' => $request->site_asset_uuid,
                'reminder_type_uuid' => $request->reminder_type_uuid,
                'reminder_date' => $request->reminder_date,
                'title' => $request->title,
                'text' => $request->text
            ]);
            $alert = (isset($result['error'])) ? 'danger' : 'success';
          if ($result['error'] != null) {
                if ($result['response_code'] == 422) {
                    $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                    throw $error;
                } else {
                    return redirect()->back()->withInput()->with( $alert , $result['message'] );
                }
            }
            return redirect()->back()->with( $alert ,$result['message'] );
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
        if (have_permission('reminder_delete')) {
            DB::beginTransaction();
            try {

                $maintenance_reminder = app('GetMaintenanceReminder')->execute([
                    'maintenance_reminder_uuid' => $uuid,
                    'site_id_in' => auth()->user()->arrayOfSiteAccess()
                ]);

                if (empty($maintenance_reminder['data']))
                return view('errors.404');

                $input_dto = [
                    'maintenance_reminder_uuid' => $uuid
                ];

                app('DeleteMaintenanceReminder')->execute($input_dto,true);
                DB::commit();
                $message = 'Maintenance reminder site berhasil dihapus';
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
    * Display a listing of the resource in datatable formats.
    *
    * @return \Illuminate\Http\Response
    */
    public function grid(Request $request)
    {

        if (have_permission('reminder_view')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value'],
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'reminder_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                    'filter_type' => $request->filter_type,
                    'day_filter' => $request->reminder_date_range,
                    'month_filter' => $request->month,
                    'year_filter' => $request->year,
                ])
            ]);

             $data = app('GetMaintenanceReminder')->execute($request->all());

            return datatables($data['data'])->skipPaging()
            ->with(["recordsTotal"    => $data['pagination']['total_data'],
            "recordsFiltered" => $data['pagination']['total_data'],
            ])
            ->rawColumns(['action'])
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('reminder_edit')) ? array_push($action, "<a href='".route('maintenance-reminder.edit',[$row->uuid])."' class='edit dropdown-item'>Edit</a>") : null;
                (have_permission('reminder_delete')) ? array_push($action,"<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                return generate_action_button($action);
            })
            ->addColumn('created_by', function ($row) {
                return $row->createdBy->name;
            })
            ->toJson();
        }

        return response()->json([
            'success' => false
        ],403);
    }
}
