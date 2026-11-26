<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteAdminController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('assign_site_admin_add_remove_site_admin')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/user','name'=>'Site Admin']
            ];
            $admin = app('GetUser')->execute([
                'role_id_in' => [-1]
            ]);
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);

            return view('site_admin.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'admin' => $admin['data'],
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
        if (have_permission('assign_site_admin_add_remove_site_admin')) {
            $request->merge($request->json()->all());
            $input_dto = [
                'admin_uuid' => $request->admin_uuid,
                'site_uuid' => $request->site_uuid
            ];
            $result = app('AddAdminToSite')->execute($input_dto);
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
        if (have_permission('assign_site_admin_add_remove_site_admin')) {
            $data = explode('*',$string);
            $input_dto = [
                'admin_uuid' => $data[0],
                'site_uuid' => $data[1]
            ];
            $result = app('RemoveAdminFromSite')->execute($input_dto);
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

        if (have_permission('assign_site_admin_add_remove_site_admin')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);
             $result = app('ListSiteAdmin')->execute($request->all());
            return datatables($result['data'])->skipPaging()
            ->with(["recordsTotal"    => $result['pagination']['total_data'],
            "recordsFiltered" => $result['pagination']['total_data'],
            ])
            ->rawColumns(['action','admin_name','site_name','on_off'])
            ->addColumn('action', function ($row) {
                $action = [
                    (have_permission('assign_site_admin_add_remove_site_admin')) ? " <button value='".$row->admin->uuid."*".$row->site->uuid."' class='delete dropdown-item' >Delete</button>" : ''
                ];
                return generate_action_button($action);
            })
            ->addColumn('on_off', function ($row) {
                return
                '<label class="switch">
                <input type="checkbox" class="available-status" value='.$row->admin_id.'|'.$row->site_id.'  '. ( ($row->is_receive_whatsapp_notifications) ? 'checked' : '' ).'>
                <span class="slider round"></span>
                </label>';
            })
            ->addColumn('admin_name', function ($row) {
                return "<a href='/user/".$row->admin->uuid."/edit'>".$row->admin->name."</a>";
            })
            ->addColumn('site_name', function ($row) {
                return "<a href='/site/".$row->site->uuid."/edit'>".$row->site->name."</a>";
            })
            ->toJson();
        }
        return view('errors.403');
    }

    public function toggleNotification (Request $request,$admin_site_id) {
        $ids = explode('|',$admin_site_id);
        $result = app('AdminSiteToggleNotification')->execute([
            'admin_id' => $ids[0],
            'site_id' => $ids[1],
        ]);

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'data' => []
        ], $result['response_code']);

    }
}
