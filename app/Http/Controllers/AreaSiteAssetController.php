<?php

namespace App\Http\Controllers;

use App\Models\SiteAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AreaSiteAssetController extends Controller
{
    public function index ($area_uuid) {
        if (have_permission('area_edit')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/area','name'=>'Area'],
                ['link' => "/area/$area_uuid/site_asset",'name'=>'Site Asset'],
            ];

            $area = app('GetArea')->execute([
                'area_uuid' => $area_uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $asset_category_filter = app('GetAssetCategory')->execute([]);

            if (empty($area['data']))
            return view('errors.404');

            return view('area.site_asset.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'area' => $area['data'],
                'asset_category_filter' => $asset_category_filter['data'],
            ]);
        }
        return view('errors.403');
    }

    public function getUnsignedSiteAsset (Request $request, $area_uuid) {

        $area = app('GetArea')->execute([
            'area_uuid' => $area_uuid,
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        if (empty($area['data']))
        return response()->json([
            'success' => false,
            'message' => 'not found'
        ],404);

        $result = SiteAsset::where('deleted_at',null)
        ->when(isset($request->search_param), function ($q) use ($request) {
            $q->where('name','ilike', "%".$request->search_param['term']."%");
        })
        ->where('site_id', $area['data']->site_id)
        ->whereNotIn('id', $area['data']->siteAsset->pluck('id')->toArray())
        ->get();

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    public function store (Request $request, $area_uuid) {
        if (have_permission('area_edit')) {
            $input = $request->json()->all();
            $result = app('StoreAreaSiteAsset')->execute([
                'area_uuid' => $area_uuid,
                'site_asset_uuid' => $input['site_asset_uuid']
            ]);
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ],200);

        }
        return response()->json([
            'success' => false,
            'message' => 'unauthorized'
        ],403);
    }

    public function destroy ($area_uuid,$area_site_asset_uuid) {

        if (have_permission('area_edit')) {
            DB::beginTransaction();
            try {
                $asset = app('GetArea')->execute([
                    'area_uuid' => $area_uuid,
                    'site_id_in' => auth()->user()->arrayOfSiteAccess()
                ]);

                if (empty($asset['data']))
                return response()->json([
                    'success' => false,
                    'message' => 'not found'
                ],404);

                $input_dto = [
                    'area_site_asset_uuid' => $area_site_asset_uuid
                ];
                app('DeleteAreaSiteAsset')->execute($input_dto,true);
                DB::commit();
                $message = 'Asset berhasil dihapus';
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
            'message' => 'unauthorized'
        ],403);
    }

    public function grid (Request $request,$area_uuid) {
        if (have_permission('area_view')) {

            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value'],
                'area_uuid' => $area_uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $area = app('GetAreaSiteAsset')->execute($request->all());

            return datatables($area['data'])->skipPaging()
            ->with([
                "recordsTotal"    => $area['pagination']['total_data'],
                "recordsFiltered" => $area['pagination']['total_data'],
                ])
                ->rawColumns(['action'])
                ->addColumn('action', function ($row) {
                    $action = [];
                    (have_permission('aset_delete')) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                    return  generate_action_button($action);
                })
                ->toJson();
            }

            return response()->json([
                'success' => false
            ],403);
    }
}
