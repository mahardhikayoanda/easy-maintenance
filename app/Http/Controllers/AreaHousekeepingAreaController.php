<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Housekeeping\MasterData\AreaHousekeeping;
use App\Models\SiteAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AreaHousekeepingAreaController extends Controller
{
    public function index ($area_uuid) {
        if (have_permission('area_edit')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/area','name'=>'Area'],
                ['link' => "/area/$area_uuid/housekeeping_area",'name'=>'Housekeeping Area'],
            ];

            $area = app('GetArea')->execute([
                'area_uuid' => $area_uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($area['data']))
            return view('errors.404');

            return view('area.housekeeping_area.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'area' => $area['data'],
            ]);
        }
        return view('errors.403');
    }

    public function getUnsignedHousekeepingArea (Request $request, $area_uuid) {
        $area = Area::where('uuid', $area_uuid)->first();

        $request->merge([
            'site_uuid' => $area->site->uuid,
            'area_id_exclude' => $area->areaHousekeepingArea->pluck('housekeeping_area_id')->unique()->toArray(),
        ]);
        $housekeeping_area = app('GetHSKAreaService')->execute($request->all());

        if (empty($housekeeping_area['data']))
        return response()->json([
            'success' => false,
            'message' => 'not found'
        ],404);

        return response()->json([
            'success' => true,
            'data' => $housekeeping_area['data']
        ]);
    }

    public function store (Request $request, $area_uuid) {
        if (have_permission('area_edit')) {
            $input = $request->json()->all();
            $result = app('AddHSKAreaToAreaService')->execute([
                'area_uuid' => $area_uuid,
                'housekeeping_area_uuid' => $input['housekeeping_area_uuid']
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

    public function destroy ($area_uuid,$housekeeping_area_uuid) {
        if (have_permission('area_edit')) {
            DB::beginTransaction();
            try {
                $asset = app('GetHSKAreaService')->execute([
                    'area_uuid' => $housekeeping_area_uuid,
                ]);

                if (empty($asset['data']))
                return response()->json([
                    'success' => false,
                    'message' => 'not found'
                ],404);

                $input_dto = [
                    'housekeeping_area_uuid' => $housekeeping_area_uuid,
                    'area_uuid' => $area_uuid
                ];

                app('RemoveHSKAreaFromAreaService')->execute($input_dto);

                DB::commit();
                $message = 'Housekeeping Area berhasil dihapus';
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
            ]);

            $area = app('ListAreaHousekeepingAreaService')->execute($request->all());

            return datatables($area['data'])->skipPaging()
            ->with([
                "recordsTotal"    => $area['pagination']['total_data'],
                "recordsFiltered" => $area['pagination']['total_data'],
                ])
                ->rawColumns(['action'])
                ->addColumn('action', function ($row) {
                    $housekeeping_area_uuid = $row->housekeepingArea->uuid;
                    $action = [];
                    //permission nya belum ini masih ngambil yang udah ada wkwk
                    (have_permission('area_housekeeping_remove')) ? array_push($action, "<button value='$housekeeping_area_uuid' class='delete dropdown-item' >Delete</button>") : null;
                    return  generate_action_button($action);
                })
                ->toJson();
            }

            return response()->json([
                'success' => false
            ],403);
    }
}
