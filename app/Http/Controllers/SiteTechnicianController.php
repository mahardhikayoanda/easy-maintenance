<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteTechnicianController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('assign_site_technician_add_remove_site_technician')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/user','name'=>'Site Technician']
            ];
            $technician = app('GetUser')->execute([
                'role_id_in' => [2]
            ]);
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);

            return view('site_technician.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'technician' => $technician['data'],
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
        if (have_permission('assign_site_technician_add_remove_site_technician')) {
            $request->merge($request->json()->all());
            $input_dto = [
                'technician_uuid' => $request->technician_uuid,
                'site_uuid' => $request->site_uuid
            ];
             $result = app('AddTechnicianToSite')->execute($input_dto);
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
        if (have_permission('assign_site_technician_add_remove_site_technician')) {
            $data = explode('*',$string);
            $input_dto = [
                'technician_uuid' => $data[0],
                'site_uuid' => $data[1]
            ];
            $result = app('RemoveTechnicianFromSite')->execute($input_dto);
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

        if (have_permission('assign_site_technician_add_remove_site_technician')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);

             $result = app('ListSiteTechnician')->execute($request->all());
            return datatables($result['data'])->skipPaging()
            ->with(["recordsTotal"    => $result['pagination']['total_data'],
            "recordsFiltered" => $result['pagination']['total_data'],
            ])
            ->rawColumns(['action','technician_name','site_name','on_off'])
            ->addColumn('action', function ($row) {
                $action = [
                    (have_permission('technician_performance_view') and $row->technician->userRole->role_id == 2) ? "<a href='".route('technician.performance', [$row->technician->uuid])."' class='edit dropdown-item'>Performance</a>" : '',
                    (have_permission('assign_site_technician_add_remove_site_technician')) ? " <button value='".$row->technician->uuid."*".$row->site->uuid."' class='delete dropdown-item' >Delete</button>" : ''
                ];
                return generate_action_button($action);
            })
            ->addColumn('technician_name', function ($row) {
                return "<a href='/user/".$row->technician->uuid."/edit'>".$row->technician->name."</a>";
            })
            ->addColumn('site_name', function ($row) {
                return "<a href='/site/".$row->site->uuid."/edit'>".$row->site->name."</a>";
            })
            ->addColumn('on_off', function ($row) {
                return
                '<label class="switch">
                <input type="checkbox" class="available-status" value='.$row->technician_id.'|'.$row->site_id.'  '. ( ($row->is_receive_whatsapp_notifications) ? 'checked' : '' ).'>
                <span class="slider round"></span>
                </label>';
            })
            ->toJson();
        }
        return view('errors.403');
    }

    public function toggleNotification (Request $request,$technician_site_id) {
        $ids = explode('|',$technician_site_id);

        $result = app('TechnicianSiteToggleNotification')->execute([
            'technician_id' => $ids[0],
            'site_id' => $ids[1],
        ]);

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'data' => []
        ], $result['response_code']);

    }
}
