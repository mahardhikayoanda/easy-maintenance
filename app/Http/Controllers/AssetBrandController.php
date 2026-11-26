<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssetBrandController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('merk_aset_view')) {

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/asset-brand','name'=>'Asset Brand']
            ];

            return view('asset_brand.index', [
                'breadcrumb' => breadcrumb($breadcrumb)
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
        if (have_permission('merk_aset_create')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/asset-brand','name'=>'Asset Brand'],
                ['link' => '/asset-brand/create','name'=>'Create']
            ];
            return view('asset_brand.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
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
        if (have_permission('merk_aset_create')) {

            if ($request->hasFile('image')) {
                $file_storage = app('StoreFileStorage')->execute([
                    'file' => $request->file('image'),
                    'location' => 'image/'. now()->format('Y-m-d'),
                    'filesystem' => 'public',
                    'compress' => false
                ], true);
            }

            $result = app('StoreAssetBrand')->execute([
                'photo_uuid' => $file_storage['data']['uuid'] ?? null,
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
    public function edit($uuid)
    {
        if (have_permission('merk_aset_edit')) {
            $asset_brand = app('GetAssetBrand')->execute([
                'asset_brand_uuid' => $uuid
            ]);

            if (empty($asset_brand['data']))
            return view('errors.404');

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/asset-brand','name'=>'Asset Brand'],
                ['link' => '/asset-brand/edit','name'=>'Edit']
            ];
            return view('asset_brand.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'asset_brand' => $asset_brand['data']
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
        if (have_permission('merk_aset_edit')) {

            if ($request->hasFile('image')) {
                $file_storage = app('StoreFileStorage')->execute([
                    'file' => $request->file('image'),
                    'location' => 'image/'. now()->format('Y-m-d'),
                    'filesystem' => 'public',
                    'compress' => false
                ], true);
            }

            $result = app('UpdateAssetBrand')->execute([
                'asset_brand_uuid' => $uuid,
                'photo_uuid' => $file_storage['data']['uuid'] ?? null,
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
        if (have_permission('merk_aset_delete')) {
            DB::beginTransaction();
            try {
                $input_dto = [
                    'asset_brand_uuid' => $uuid
                ];
                app('DeleteAssetBrand')->execute($input_dto,true);
                DB::commit();
                $message = 'AssetBrand berhasil dihapus';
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
        if (have_permission('merk_aset_view')) {
            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value']
            ]);

            $asset_brand = app('GetAssetBrand')->execute($request->all());

            return datatables($asset_brand['data'])->skipPaging()
            ->with(["recordsTotal"    => $asset_brand['pagination']['total_data'],
            "recordsFiltered" => $asset_brand['pagination']['total_data'],
            ])
            ->rawColumns(['action','profile_picture'])
            ->addColumn('profile_picture', function ($row) {
                return (isset($row->photo)) ?
                "<img src='".$row->photo->generateUrl()->url."' width='100px' />"
                :
                "<img src='img/no_picture.png' width='100px' />";
            })
            ->addColumn('action', function ($row) {
                $action = [
                    (have_permission('merk_aset_edit')) ? "<a href='".route('asset-brand.edit',[$row->uuid])."' class='edit dropdown-item'>Edit</a>" : '',
                    (have_permission('merk_aset_delete')) ? " <button value='$row->uuid' class='delete dropdown-item' >Delete</button>" : ''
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
