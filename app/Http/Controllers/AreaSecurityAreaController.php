<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Security\MasterData\AreaSecurity;
use App\Models\SiteAsset;
use App\Traits\Identifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AreaSecurityAreaController extends Controller
{
    use Identifier;
    public function index ($area_uuid) {     
        if (have_permission('area_edit')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/area','name'=>'Area'],
                ['link' => "/area/$area_uuid/security_area",'name'=>'Security Area'],
            ];

            $area = app('GetArea')->execute([
                'area_uuid' => $area_uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($area['data']))
            return view('errors.404');

            return view('area.security_area.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'area' => $area['data'],
            ]);
        }
        return view('errors.403');
    }

    public function getUnsignedSecurityArea (Request $request, $area_uuid) 
    {
        $area = Area::where('uuid', $area_uuid)->first();

        $security_area = app('GetSCRAreaService')->execute([
            'site_uuid' => $area->site->uuid,
            'area_id_exclude' => $area->areaSecurityArea->pluck('security_area_id')->unique()->toArray(),
        ]);

        if (empty($security_area['data']))
        return response()->json([
            'success' => false,
            'message' => 'not found'
        ],404);

        return response()->json([
            'success' => true,
            'data' => $security_area['data']
        ]);
    }

    public function store (Request $request, $area_uuid) {
        if (have_permission('area_edit')) {
            $input = $request->json()->all();
            $result = app('AddSCRAreaToAreaService')->execute([
                'area_uuid' => $area_uuid,
                'security_area_uuid' => $input['security_area_uuid']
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

    public function destroy ($area_uuid,$security_area_uuid) {
        if (have_permission('area_edit')) {
            DB::beginTransaction();
            try {
                $asset = app('GetSCRAreaService')->execute([
                    'area_uuid' => $security_area_uuid,
                ]);

                if (empty($asset['data']))
                return response()->json([
                    'success' => false,
                    'message' => 'not found'
                ],404);

                $input_dto = [
                    'security_area_uuid' => $security_area_uuid,
                    'area_uuid' => $area_uuid
                ];

                app('RemoveSCRAreaFromAreaService')->execute($input_dto);

                DB::commit();
                $message = 'Security Area berhasil dihapus';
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

            $area = app('ListAreaSecurityAreaService')->execute($request->all());

            return datatables($area['data'])->skipPaging()
            ->with([
                "recordsTotal"    => $area['pagination']['total_data'],
                "recordsFiltered" => $area['pagination']['total_data'],
                ])
                ->rawColumns(['action'])
                ->addColumn('action', function ($row) {
                    $security_area_uuid = $row->securityArea->uuid;
                    $action = [];
                    //permission nya belum ini masih ngambil yang udah ada wkwk
                    (have_permission('area_security_remove')) ? array_push($action, "<button value='$security_area_uuid' class='delete dropdown-item' >Delete</button>") : null;
                    return  generate_action_button($action);
                })
                ->toJson();
            }

            return response()->json([
                'success' => false
            ],403);
    }
}
