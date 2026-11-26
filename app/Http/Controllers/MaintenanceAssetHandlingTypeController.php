<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class MaintenanceAssetHandlingTypeController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index () {
        if (have_permission('pengecekan_aset_view')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/maintenance-asset-handling-type','name'=>'Asset Handling']
            ];
            $asset_category_filter = app('GetAssetCategory')->execute([]);
            $asset_sub_category_filter = app('GetAssetSubCategory')->execute([]);

            return view('maintenance_asset_handling_type.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'asset_category_filter' => $asset_category_filter['data'],
                'asset_sub_category_filter' => $asset_sub_category_filter['data']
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
        if (have_permission('pengecekan_aset_create')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/maintenance-asset-handling-type','name'=>'Asset Handling'],
                ['link' => '/maintenance-asset-handling-type/create','name'=>'Create']
            ];

            $asset_category = app('GetAssetCategory')->execute([]);

            return view('maintenance_asset_handling_type.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'asset_category' => $asset_category['data']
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

        if (have_permission('pengecekan_aset_create')) {
            $result = app('StoreMaintenanceAssetHandlingType')->execute([
                'asset_category_uuid' => $request->asset_category_uuid,
                'asset_sub_category_uuid' => $request->asset_sub_category_uuid,
                'unit_of_measure' => $request->unit_of_measure,
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description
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
        if (have_permission('pengecekan_aset_view')) {

            $site_category = app('GetMaintenanceAssetHandlingType')->execute([
                'asset_sub_category_uuid' => $request->asset_sub_category_uuid,
                'asset_category_uuid' => $request->asset_category_uuid ?? null,
                'search_param' => $request->search_param['term'] ?? null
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
    * Show the form for editing the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function edit($uuid)
    {
        if (have_permission('pengecekan_aset_edit')) {
            $maintenance_asset_handling_type = app('GetMaintenanceAssetHandlingType')->execute([
                'maintenance_asset_handling_type_uuid' => $uuid
            ]);

            if (empty($maintenance_asset_handling_type['data']))
            return view('errors.404');

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/maintenance-asset-handling-type','name'=>'Asset Sub Category'],
                ['link' => '/maintenance-asset-handling-type/edit','name'=>'Edit']
            ];

            $asset_category = app('GetAssetCategory')->execute([]);
            $asset_sub_category = app('GetAssetSubCategory')->execute([
                'asset_category_uuid' => $maintenance_asset_handling_type['data']->assetCategory->uuid
            ]);

            return view('maintenance_asset_handling_type.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'asset_category' => $asset_category['data'],
                'asset_sub_category' => $asset_sub_category['data'],
                'maintenance_asset_handling_type' => $maintenance_asset_handling_type['data']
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
        if (have_permission('pengecekan_aset_edit')) {
            $result = app('UpdateMaintenanceAssetHandlingType')->execute([
                'maintenance_asset_handling_type_uuid' => $uuid,
                'asset_category_uuid' => $request->asset_category_uuid,
                'asset_sub_category_uuid' => $request->asset_sub_category_uuid,
                'unit_of_measure' => $request->unit_of_measure,
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description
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
        if (have_permission('pengecekan_aset_delete')) {
            DB::beginTransaction();
            try {
                $input_dto = [
                    'maintenance_asset_handling_type_uuid' => $uuid
                ];

                app('DeleteMaintenanceAssetHandlingType')->execute($input_dto,true);
                DB::commit();

                $message = 'Penanganan asset berhasil dihapus';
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
        if (have_permission('pengecekan_aset_view')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value']
            ]);

            $datat = app('GetMaintenanceAssetHandlingType')->execute($request->all());
            return  datatables($datat['data'])->skipPaging()
            ->with(["recordsTotal"    => $datat['pagination']['total_data'],
            "recordsFiltered" => $datat['pagination']['total_data'],
            ])
            ->rawColumns(['action','asset_sub_category'])
            ->addColumn('asset_sub_category', function ($row) {
                return $row->assetSubCategory->name ?? '-';
            })
            ->addColumn('action', function ($row) {
                $action = [
                    (have_permission('pengecekan_aset_edit')) ? "<a href='".route('maintenance-asset-handling-type.edit',[$row->uuid])."' class='edit dropdown-item'>Edit</a>" : '',
                    (have_permission('pengecekan_aset_delete')) ? " <button value='$row->uuid' class='delete dropdown-item' >Delete</button>" : ''
                ];
                return generate_action_button($action);
            })
            ->toJson();
        }
        return response()->json([
            'success' => false
        ],403);
    }

}
