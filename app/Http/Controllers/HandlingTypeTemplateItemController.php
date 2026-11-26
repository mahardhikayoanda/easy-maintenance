<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HandlingTypeTemplateItemController extends Controller
{

     /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index($uuid)
    {
        if (have_permission('template_pengecekan_add_remove_item')) {

            $handling_type_template = app('GetHandlingTypeTemplate')->execute([
                'handling_type_template_uuid' => $uuid,
            ]);

             $handling_type_template_item = app('GetHandlingTypeTemplateItem')->execute([
                "handling_type_template_uuid" => $uuid,
                'order_by' => 'row_index',
                "order_type" => 'asc'
            ]);
            if (empty($handling_type_template['data']))
            return view('errors.404');

            $asset_category = app('GetAssetCategory')->execute([]);
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/handling-type-template','name'=>'Template Pengecekan'],
                ['link' => "/handling-type-template/$uuid/item",'name'=>'Item']
            ];

            $maintenance_asset_handling_type = app('GetMaintenanceAssetHandlingType')->execute([]);

            return view('handling_type_template.item.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'asset_category' => $asset_category['data'],
                'handling_type_template' => $handling_type_template['data'],
                'maintenance_asset_handling_type' => $maintenance_asset_handling_type['data'],
                'handling_type_template_item' => $handling_type_template_item['data']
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
        if (have_permission('template_pengecekan_add_remove_item')) {
            $request->merge($request->json()->all());
            $input_dto = [
                'maintenance_asset_handling_type_uuid' => $request->maintenance_asset_handling_type_uuid,
                'handling_type_template_uuid' => $request->uuid
            ];
            $result = app('StoreHandlingTypeTemplateItem')->execute($input_dto);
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
    public function destroy($handling_type_template_uuid, $uuid)
    {
        if (have_permission('template_pengecekan_add_remove_item')) {
            $input_dto = [
                'maintenance_asset_handling_type_uuid' => $uuid,
                'handling_type_template_uuid' => $handling_type_template_uuid
            ];
            $result = app('DeleteHandlingTypeTemplateItem')->execute($input_dto);
            return response()->json([
                'success' => true,
                'message' => $result['message']
            ], $result['response_code']);
        }
        return view('errors.403');
    }


    public function getAvailableAssetHandlingType(Request $request,$handling_type_template_uuid, $uuid=null)
    {
        if (have_permission('pengecekan_aset_view')) {

            $handling_type_template = app('GetHandlingTypeTemplate')->execute([
                'handling_type_template_uuid' => $handling_type_template_uuid
            ])['data'];

            $site_category = app('GetMaintenanceAssetHandlingType')->execute([
                'maintenance_asset_handling_type_uuid' => $uuid,
                'asset_sub_category_uuid' => $request->asset_sub_category_uuid,
                'asset_category_uuid' => $request->asset_category_uuid ?? null,
                'search_param' => $request->search_param['term'] ?? null,
                'maintenance_asset_handling_id_not_in' => $handling_type_template->handlingTypeTemplateItem->pluck('maintenance_asset_handling_type_id')->toArray()
            ]);
            return response()->json([
                'success' => true,
                'data' => $site_category['data']
            ],200);
        }
        return response()->json([
            'success' => true,
            'data' => []
        ],403);
    }
    /**
    * Display a listing of the resource in datatable formats.
    *
    * @return \Illuminate\Http\Response
    */
    public function grid(Request $request, $uuid)
    {

        if (have_permission('template_pengecekan_add_remove_item')) {
            $request->merge([
                'per_page' => 9999,
                'page' => 1,
                'with_pagination' => true,
                'handling_type_template_uuid' => $uuid
            ]);
            $result = app('GetHandlingTypeTemplateItem')->execute($request->all());

            return datatables($result['data'])->skipPaging()
            ->with(["recordsTotal"    => $result['pagination']['total_data'],
            "recordsFiltered" => $result['pagination']['total_data'],
            ])
            ->rawColumns(['action','manager_name','site_name'])
            ->addColumn('asset_category_name', function ($row) {
                return  $row->maintenanceAssetHandlingType->assetCategory->name;
            })
            ->addColumn('asset_sub_category_name', function ($row) {
                return  $row->maintenanceAssetHandlingType->assetSubCategory->name;
            })
            ->addColumn('handling_type_info', function ($row) {
                return  $row->maintenanceAssetHandlingType->assetCategory->name ." | ". $row->maintenanceAssetHandlingType->assetSubCategory->name ." | ". $row->maintenanceAssetHandlingType->name;
            })
            ->addColumn('action', function ($row) {
                $action = [
                    (have_permission('template_pengecekan_add_remove_item')) ? " <button value='".$row->maintenanceAssetHandlingType->uuid."' class='delete dropdown-item' >Delete</button>" : ''
                ];
                return generate_action_button($action);
            })
            ->toJson();
        }
        return view('errors.403');
    }

    public function reOrder (Request $request, $handling_type_template_uuid) {

        $request->merge($request->json()->all());

        $data = collect($request->all());
        $data = $data->transform(function($dt) {
            return [
                "row_index" => $dt[0],
                "uuid" => $dt[1],
                "name" => $dt[2]
            ];
        });

        app('ReOrderHandlingTypeTemplateItem')->execute([
            'handling_type_template_uuid' => $handling_type_template_uuid,
            'handling_type_template_items' => $data->sortBy('row_index')->values()->all()
        ]);
        return response()->json([
            "success" => true,
            "data" => []
        ],200);
    }
}
