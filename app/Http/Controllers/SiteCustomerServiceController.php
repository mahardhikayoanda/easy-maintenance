<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteCustomerServiceController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('assign_site_customer_service_add_remove_site_customer_service')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/user','name'=>'Site Customer Service']
            ];
            $customer_service = app('GetUser')->execute([
                'role_id_in' => [-2]
            ]);
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);

            return view('site_customer_service.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'customer_service' => $customer_service['data'],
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
        if (have_permission('assign_site_customer_service_add_remove_site_customer_service')) {
            $request->merge($request->json()->all());
            $input_dto = [
                'customer_service_uuid' => $request->customer_service_uuid,
                'site_uuid' => $request->site_uuid
            ];
            $result = app('AddCustomerServiceToSite')->execute($input_dto);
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
        if (have_permission('assign_site_customer_service_add_remove_site_customer_service')) {
            $data = explode('*',$string);
            $input_dto = [
                'customer_service_uuid' => $data[0],
                'site_uuid' => $data[1]
            ];
            $result = app('RemoveCustomerServiceFromSite')->execute($input_dto);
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

        if (have_permission('assign_site_customer_service_add_remove_site_customer_service')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);
             $result = app('ListSiteCustomerService')->execute($request->all());
            return datatables($result['data'])->skipPaging()
            ->with(["recordsTotal"    => $result['pagination']['total_data'],
            "recordsFiltered" => $result['pagination']['total_data'],
            ])
            ->rawColumns(['action','customer_service_name','site_name','on_off'])
            ->addColumn('action', function ($row) {
                $action = [
                    (have_permission('assign_site_customer_service_add_remove_site_customer_service')) ? " <button value='".$row->customerService->uuid."*".$row->site->uuid."' class='delete dropdown-item' >Delete</button>" : ''
                ];
                return generate_action_button($action);
            })
            ->addColumn('on_off', function ($row) {
                return
                '<label class="switch">
                <input type="checkbox" class="available-status" value='.$row->customer_service_id.'|'.$row->site_id.'  '. ( ($row->is_receive_whatsapp_notifications) ? 'checked' : '' ).'>
                <span class="slider round"></span>
                </label>';
            })
            ->addColumn('customer_service_name', function ($row) {
                return "<a href='/user/".$row->customerService->uuid."/edit'>".$row->customerService->name."</a>";
            })
            ->addColumn('site_name', function ($row) {
                return "<a href='/site/".$row->site->uuid."/edit'>".$row->site->name."</a>";
            })
            ->toJson();
        }
        return view('errors.403');
    }

    public function getAssignedCustomerServiceBySite (Request $request) {
        $result = app('ListSiteCustomerService')->execute([
            'site_uuid' => $request->site_uuid ?? null,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'with_pagination' => false
        ]);

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'data' => $result['data']->pluck('customer_service')->unique()
        ], $result['response_code']);
    }

    public function toggleNotification (Request $request,$customer_service_site_id) {
        $ids = explode('|',$customer_service_site_id);
        $result = app('CustomerServiceSiteToggleNotification')->execute([
            'customer_service_id' => $ids[0],
            'site_id' => $ids[1],
        ]);

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'data' => []
        ], $result['response_code']);

    }
}
