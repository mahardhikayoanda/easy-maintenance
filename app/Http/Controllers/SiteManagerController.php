<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteManagerController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('assign_site_manager_add_remove_site_manager')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/user','name'=>'Site Manager']
            ];
            $manager = app('GetUser')->execute([
                'role_id_in' => [3,4,5]
            ]);
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);

            return view('site_manager.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'manager' => $manager['data'],
                'site' => $site['data'],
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
        if (have_permission('assign_site_manager_add_remove_site_manager')) {
            $request->merge($request->json()->all());
            $input_dto = [
                'manager_uuid' => $request->manager_uuid,
                'site_uuid' => $request->site_uuid
            ];
            $result = app('AddManagerToSite')->execute($input_dto);
            return response()->json([
                'success' => $result['error'] ? false : true,
                'message' => $result['message']
            ], $result['response_code']);
        }
        return view('errors.403');
    }

    /**
    * Remove the specified resource from storage.
    *
    * @param  string  $uuid
    * @return \Illuminate\Http\Response
    */
    public function destroy($string)
    {
        if (have_permission('assign_site_manager_add_remove_site_manager')) {
            $data = explode('*',$string);
            $input_dto = [
                'manager_uuid' => $data[0],
                'site_uuid' => $data[1]
            ];
            $result = app('RemoveManagerFromSite')->execute($input_dto);
            return response()->json([
                'success' => true,
                'message' => $result['message']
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

        if (have_permission('assign_site_manager_add_remove_site_manager')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);
             $result = app('ListSiteManager')->execute($request->all());
            return datatables($result['data'])->skipPaging()
            ->with(["recordsTotal"    => $result['pagination']['total_data'],
            "recordsFiltered" => $result['pagination']['total_data'],
            ])
            ->rawColumns(['action','manager_name','site_name','on_off'])
            ->addColumn('action', function ($row) {
                $action = [
                    (have_permission('assign_site_manager_add_remove_site_manager')) ? " <button value='".$row->manager->uuid."*".$row->site->uuid."' class='delete dropdown-item' >Delete</button>" : ''
                ];
                return generate_action_button($action);
            })
            ->addColumn('on_off', function ($row) {
                return
                '<label class="switch">
                <input type="checkbox" class="available-status" value='.$row->manager_id.'|'.$row->site_id.'  '. ( ($row->is_receive_whatsapp_notifications) ? 'checked' : '' ).'>
                <span class="slider round"></span>
                </label>';
            })
            ->addColumn('manager_name', function ($row) {
                return "<a href='/user/".$row->manager->uuid."/edit'>".$row->manager->name."</a>";
            })
            ->addColumn('site_name', function ($row) {
                return "<a href='/site/".$row->site->uuid."/edit'>".$row->site->name."</a>";
            })
            ->toJson();
        }
        return view('errors.403');
    }

    public function getAssignedManagerBySite (Request $request) {
        $result = app('ListSiteManager')->execute([
            'site_uuid' => $request->site_uuid ?? null,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'with_pagination' => false
        ]);

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'data' => $result['data']->pluck('manager')->unique()
        ], $result['response_code']);
    }

    public function toggleNotification (Request $request,$manager_site_id) {
        $ids = explode('|',$manager_site_id);
        $result = app('ManagerSiteToggleNotification')->execute([
            'manager_id' => $ids[0],
            'site_id' => $ids[1],
        ]);

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'data' => []
        ], $result['response_code']);

    }
}
