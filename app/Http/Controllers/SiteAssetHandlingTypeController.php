<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteAssetHandlingTypeController extends Controller
{
     /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index($uuid)
    {
        if (have_permission('assign_jenis_pengecekan_aset_add_remove_jenis_pengecekan')) {

            $asset = app('GetSiteAsset')->execute([
                'site_asset_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($asset['data']))
            return view('errors.404');

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/asset','name'=>'Asset'],
                ['link' => "/user/$uuid/site-asset-handling-type",'name'=>'Penanganan Aset']
            ];

            $maintenance_asset_handling_type = app('GetMaintenanceAssetHandlingType')->execute([
                // 'asset_category_uuid' => $asset['data']->assetCategory->uuid,
                // 'asset_sub_category_uuid' => $asset['data']->assetSubCategory->uuid
            ]);

            return view('site_asset_handling_type.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'asset' => $asset['data'],
                'maintenance_asset_handling_type' => $maintenance_asset_handling_type['data']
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
    public function store(Request $request, $uuid)
    {
        if (have_permission('assign_jenis_pengecekan_aset_add_remove_jenis_pengecekan')) {
            $request->merge($request->json()->all());
            $input_dto = [
                'maintenance_asset_handling_type_uuid' => $request->maintenance_asset_handling_type_uuid,
                'site_asset_uuid' => $request->uuid
            ];
            $result = app('AddSiteAssetHandlingType')->execute($input_dto);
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
    public function destroy($site_asset_uuid, $uuid)
    {
        if (have_permission('assign_jenis_pengecekan_aset_add_remove_jenis_pengecekan')) {
            $input_dto = [
                'maintenance_asset_handling_type_uuid' => $uuid,
                'site_asset_uuid' => $site_asset_uuid
            ];
            $result = app('RemoveSiteAssetHandlingType')->execute($input_dto);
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
    public function grid(Request $request, $uuid)
    {

        if (have_permission('assign_jenis_pengecekan_aset_add_remove_jenis_pengecekan')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value'],
                'site_asset_uuid' => $uuid
            ]);
            $result = app('ListSiteAssetHandlingType')->execute($request->all());

            return datatables($result['data'])->skipPaging()
            ->with(["recordsTotal"    => $result['pagination']['total_data'],
            "recordsFiltered" => $result['pagination']['total_data'],
            ])
            ->rawColumns(['action','manager_name','site_name'])
            ->addColumn('handling_type_info', function ($row) {
                return  $row->maintenanceAssetHandlingType->assetCategory->name ." | ". $row->maintenanceAssetHandlingType->assetSubCategory->name ." | ". $row->maintenanceAssetHandlingType->name;
            })
            ->addColumn('action', function ($row) {
                $action = [
                    (have_permission('assign_jenis_pengecekan_aset_add_remove_jenis_pengecekan')) ? " <button value='".$row->maintenanceAssetHandlingType->uuid."' class='delete dropdown-item' >Delete</button>" : ''
                ];
                return generate_action_button($action);
            })
            ->toJson();
        }
        return view('errors.403');
    }
}
