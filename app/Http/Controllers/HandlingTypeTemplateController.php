<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HandlingTypeTemplateController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('template_pengecekan_view')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/handling-type-template','name'=>'Template Pengecekan']
            ];
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            $asset_category = app('GetAssetCategory')->execute([]);
            $asset_sub_category = app('GetAssetSubCategory')->execute([]);
            return view('handling_type_template.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_filter' => $site['data'],
                'asset_category_filter' => $asset_category['data'],
                'asset_sub_category_filter' => $asset_sub_category['data'],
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
        if (have_permission('template_pengecekan_create')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/handling-type-template','name'=>'Template Pengecekan'],
                ['link' => '/handling-type-template/create','name'=>'Create']
            ];


            $asset_category = app('GetAssetCategory')->execute([]);
            $asset_sub_category = app('GetAssetSubCategory')->execute([]);
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            return view('handling_type_template.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'asset_category' => $asset_category['data'],
                'asset_sub_category' => $asset_sub_category['data'],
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
        if (have_permission('template_pengecekan_create')) {
            $result = app('StoreHandlingTypeTemplate')->execute([
                'name' => $request->name,
                'code' => $request->code,
                'site_uuid' => $request->site_uuid,
                'asset_category_uuid' => $request->asset_category_uuid,
                'asset_sub_category_uuid' => $request->asset_sub_category_uuid,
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
    public function edit($uuid)
    {
        if (have_permission('template_pengecekan_edit')) {
            $handling_type_template = app('GetHandlingTypeTemplate')->execute([
                'handling_type_template_uuid' => $uuid
            ]);

            if (empty($handling_type_template['data']))
            return view('errors.404');

            $asset_category = app('GetAssetCategory')->execute([]);
            $asset_sub_category = app('GetAssetSubCategory')->execute([
                'asset_category_uuid' => $handling_type_template['data']->assetCategory->uuid ?? null
            ]);
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/handling-type-template','name'=>'Template Pengecekan'],
                ['link' => "/handling-type-template/$uuid/edit",'name'=>'Edit']
            ];
            return view('handling_type_template.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'handling_type_template' => $handling_type_template['data'],
                'site' => $site['data'],
                'asset_sub_category' => $asset_sub_category['data'],
                'asset_category' => $asset_category['data'],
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
        if (have_permission('template_pengecekan_edit')) {
            $handling_type_template = app('GetHandlingTypeTemplate')->execute([
                'role_uuid' => $uuid
            ]);

            if (empty($handling_type_template['data']))
            return view('errors.404');

            $result = app('UpdateHandlingTypeTemplate')->execute([
                'handling_type_template_uuid' => $uuid,
                'name' => $request->name,
                'code' => $request->code,
                'site_uuid' => $request->site_uuid,
                'asset_category_uuid' => $request->asset_category_uuid,
                'asset_sub_category_uuid' => $request->asset_sub_category_uuid,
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
        if (have_permission('template_pengecekan_delete')) {
            DB::beginTransaction();
            try {

                $handling_type_template = app('GetHandlingTypeTemplate')->execute([
                    'role_uuid' => $uuid
                ]);

                if (empty($handling_type_template['data']))
                return response()->json([
                    'success' => false,
                    'message' => 'not found'
                ],404);

                $input_dto = [
                    'handling_type_template_uuid' => $uuid
                ];

                app('DeleteHandlingTypeTemplate')->execute($input_dto,true);
                DB::commit();
                $message = 'Template pengecekan berhasil dihapus';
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
        return response()->json([
            'success' => false,
            'message' => 'not authorized'
        ],403);
    }

    /**
    * Display a listing of the resource in datatable formats.
    *
    * @return \Illuminate\Http\Response
    */
    public function grid(Request $request)
    {
        if (have_permission('template_pengecekan_view')) {

            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value']
            ]);

            $handling_type_template = app('GetHandlingTypeTemplate')->execute($request->all());
            return datatables($handling_type_template['data'])->skipPaging()
            ->with(["recordsTotal"    => $handling_type_template['pagination']['total_data'],
            "recordsFiltered" => $handling_type_template['pagination']['total_data'],
            ])
            ->rawColumns(['action'])
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('template_pengecekan_add_remove_item')) ? array_push($action, "<a href='".route('handling-type-template-item', [$row->uuid])."' class='dropdown-item'>Item</a>") : null;
                (have_permission('template_pengecekan_edit')) ? array_push($action, "<a href='".route('handling-type-template.edit', [$row->uuid])."' class='edit dropdown-item'>Edit</a>") : null;
                (have_permission('template_pengecekan_delete')) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                return generate_action_button($action);
            })
            ->toJson();
        }

        return response()->json([
            'success' => false
        ],403);
    }
}
