<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteAssetImageController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index($uuid)
    {
        if (have_permission('gambar_aset_view')) {

            $asset = app('GetSiteAsset')->execute([
                'site_asset_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($asset['data']))
            return view('errors.404');

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/asset','name'=>'Asset'],
                ['link' => "/asset/$uuid/site-asset-image",'name'=>'Image']
            ];
            return view('site_asset_image.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'asset' => $asset['data']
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
        if (have_permission('gambar_aset_add')) {

            $asset = app('GetSiteAsset')->execute([
                'site_asset_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($asset['data']))
            return response()->json([
                'success' => false,
                'message' => 'Access denied'
            ],403);

            if ($request->hasFile('upload_image')) {
                $file_storage = app('StoreFileStorage')->execute([
                    'file' => $request->file('upload_image'),
                    'location' => 'asset-image/'. now()->format('Y-m-d'),
                    'filesystem' => 'public',
                    'compress' => true
                ], true);

                $result = app('StoreSiteAssetImage')->execute([
                    'site_asset_uuid' => $uuid,
                    'photo_uuid' => $file_storage['data']->uuid,
                    'name' => $file_storage['data']->name,
                ]);

                if ($result['error'] != null) {
                    $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                    throw $error;
                }
                return response()->json([
                    'success' => true,
                    'message' => $result['message']
                ],200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Image requred'
                ],400);
            }
        }
        return view('errors.403');
    }

    /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
    public function destroy($uuid,$site_asset_image_uuid)
    {
        if (have_permission('gambar_aset_delete')) {
            DB::beginTransaction();

            $asset = app('GetSiteAsset')->execute([
                'site_asset_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($asset['data']))
            return response()->json([
                'success' => false,
                'message' => 'Access denied'
            ],403);

            try {
                $input_dto = [
                    'site_asset_image_uuid' => $site_asset_image_uuid
                ];
                app('DeleteSiteAssetImage')->execute($input_dto,true);
                DB::commit();
                $message = 'Gambar berhasil dihapus';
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
    public function grid(Request $request, $asset_uuid)
    {
        if (have_permission('gambar_aset_view')) {

            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value'],
                'site_asset_uuid' => $asset_uuid
            ]);

            $site_asset_image = app('GetSiteAssetImage')->execute($request->all());

            return datatables($site_asset_image['data'])->skipPaging()
            ->with(["recordsTotal"    => $site_asset_image['pagination']['total_data'],
            "recordsFiltered" => $site_asset_image['pagination']['total_data'],
            ])
            ->rawColumns(['action','image_preview'])
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('gambar_aset_view')) ? array_push($action, "<a href='".$row->photo->generateUrl()->url."' target='_blank' class='dropdown-item' >Preview</a>") : null;
                (have_permission('gambar_aset_delete')) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                return generate_action_button($action);
            })
            ->addColumn('image_preview', function ($row) {
                return (isset($row->photo)) ?
                "<img src='".$row->photo->generateUrl()->url."' width='200px' />"
                :
                "<img src='img/no_picture.png' width='200px' />";
            })
            ->toJson();
        }

        return response()->json([
            'success' => false
        ],403);
    }
}
