<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteAssetFileController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index($uuid)
    {
        if (have_permission('file_aset_view')) {

            $asset = app('GetSiteAsset')->execute([
                'site_asset_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($asset['data']))
            return view('errors.404');

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/asset','name'=>'Asset'],
                ['link' => "/asset/$uuid/site-asset-file",'name'=>'File']
            ];
            return view('site_asset_file.index', [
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
    public function store(Request $request,$uuid)
    {
        if (have_permission('file_aset_add')) {

            $asset = app('GetSiteAsset')->execute([
                'site_asset_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($asset['data']))
            return response()->json([
                'success' => false,
                'message' => 'Access denied'
            ],403);

            if ($request->hasFile('upload_file')) {
                $file_storage = app('StoreFileStorage')->execute([
                    'file' => $request->file('upload_file'),
                    'location' => 'asset-file/'. now()->format('Y-m-d'),
                    'filesystem' => 'public',
                    'compress' => false
                ], true);

                $result = app('StoreSiteAssetFile')->execute([
                    'site_asset_uuid' => $uuid,
                    'file_uuid' => $file_storage['data']->uuid,
                    'name' => $request->file('upload_file')->getClientOriginalName(),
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
    public function destroy($uuid, $site_asset_file_uuid)
    {
        if (have_permission('file_aset_delete')) {
            DB::beginTransaction();
            try {

                $asset = app('GetSiteAsset')->execute([
                    'site_asset_uuid' => $uuid,
                    'site_id_in' => auth()->user()->arrayOfSiteAccess()
                ]);

                if (empty($asset['data']))
                return response()->json([
                    'success' => false,
                    'message' => 'Access denied'
                ],403);

                $input_dto = [
                    'site_asset_file_uuid' => $site_asset_file_uuid
                ];
                app('DeleteSiteAssetFile')->execute($input_dto,true);
                DB::commit();
                $message = 'File berhasil dihapus';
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
    public function grid(Request $request, $uuid)
    {
        if (have_permission('file_aset_view')) {

            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value'],
                'site_asset_uuid' => $uuid
            ]);

            $site_asset_image = app('GetSiteAssetFile')->execute($request->all());

            return datatables($site_asset_image['data'])->skipPaging()
            ->with(["recordsTotal"    => $site_asset_image['pagination']['total_data'],
            "recordsFiltered" => $site_asset_image['pagination']['total_data'],
            ])
            ->rawColumns(['action','image_preview'])
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('file_aset_view')) ? array_push($action, "<a href='".$row->file->generateUrl()->url."' target='_blank' class='dropdown-item' >Download</a>") : null;
                (have_permission('file_aset_delete')) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                return generate_action_button($action);
            })
            ->addColumn('file_preview', function ($row) {
                return (isset($row->name)) ?
                $row->name
                :
                "no file";
            })
            ->toJson();
        }

        return response()->json([
            'success' => false
        ],403);
    }
}
