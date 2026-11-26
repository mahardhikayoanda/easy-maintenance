<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AreaController extends Controller
{
    public function index () {
        // return app('GetArea')->execute([
        //     'site_uuid' => 'af586cba-3d4f-11ed-a96b-8afe827cb025'
        // ])['data'][0]->site_asset;
        if (have_permission('area_view')) {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/area','name'=>'Area']
            ];

            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            return view('area.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_filter' => $site['data'],
            ]);
        }
        return view('errors.403');
    }

    public function create () {

        if (have_permission('area_create')) {

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/area','name'=>'Area'],
                ['link' => '/area/create','name'=>'Create']
            ];
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);

            return view('area.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site' => $site['data'],
            ]);
        }
        return view('errors.403');
    }

    public function store (Request $request) {
        if (have_permission('area_create')) {
            $result = app('StoreArea')->execute([
                 'site_uuid' => $request->site_uuid,
                 'name' => $request->name,
                 'code' => $request->code,
                 'detail_location' => $request->detail_location,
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
        if (have_permission('area_view')) {

            $get_area = app('GetArea')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'area_uuid' => $uuid,
                'site_uuid' => $request->site_uuid ?? null,
                'search_param' => $request->search_param['term'] ?? null
            ]);
            return response()->json([
                'success' => true,
                'data' => $get_area['data']
            ],200);
        }
        return response()->json([
            'success' => true,
            'data' => []
        ],403);
    }

    public function edit ($uuid) {
        if (have_permission('area_edit')) {
            $area = app('GetArea')->execute([
                'area_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($area['data']))
            return view('errors.404');

            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/area','name'=>'Area'],
                ['link' => "/area/$uuid/edit",'name'=>'Edit']
            ];
            return view('area.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'area' => $area['data'],
                'site' => $site['data'],
            ]);
        }
        return view('errors.403');
    }

    public function update (Request $request,$uuid) {
        if (have_permission('area_edit')) {

            $asset = app('GetArea')->execute([
                'area_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($asset['data']))
            return view('errors.404');

             $result = app('UpdateArea')->execute([
                'area_uuid' => $uuid,
                'site_uuid' => $request->site_uuid,
                'name' => $request->name,
                'code' => $request->code,
                'detail_location' => $request->detail_location,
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

    public function destroy ($uuid) {
        if (have_permission('area_delete')) {
            DB::beginTransaction();
            try {
                $asset = app('GetArea')->execute([
                    'area_uuid' => $uuid,
                    'site_id_in' => auth()->user()->arrayOfSiteAccess()
                ]);

                if (empty($asset['data']))
                return view('errors.404');

                $input_dto = [
                    'area_uuid' => $uuid
                ];
                app('DeleteArea')->execute($input_dto,true);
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

    public function grid (Request $request) {
        if (have_permission('area_view')) {

            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value'],
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $area = app('GetArea')->execute($request->all());

            return datatables($area['data'])->skipPaging()
            ->with([
                "recordsTotal"    => $area['pagination']['total_data'],
                "recordsFiltered" => $area['pagination']['total_data'],
                ])
                ->rawColumns(['action'])
                ->addColumn('action', function ($row) {
                    $action = [];
                     (have_permission('area_edit')) ? array_push($action, "<a href='".route('area.site-asset', [$row->uuid])."' class='dropdown-item'>List Asset</a>" ) : null;
                     (have_permission('area_edit')) ? array_push($action, "<a href='".route('area.security-area', [$row->uuid])."' class='dropdown-item'>List Security Area</a>" ) : null;
                     (have_permission('area_edit')) ? array_push($action, "<a href='".route('area.housekeeping-area', [$row->uuid])."' class='dropdown-item'>List Housekeeping Area</a>" ) : null;
                     (have_permission('area_edit')) ? array_push($action, "<a href='".route('area.edit', [$row->uuid])."' class='edit dropdown-item'>Edit</a>" ) : null;
                    (have_permission('area_delete')) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                    return "<div class='row'><a href='/area/$row->uuid/complaint-form-qr' target='_blank' class='btn btn-default btn-sm mr-1'><i class='fa-solid fa-qrcode'></i></a>". generate_action_button($action)."</div>";
                })
                ->toJson();
            }

            return response()->json([
                'success' => false
            ],403);
    }

    public function getComplaintFormQrCode($area_uuid)
    {
        $qr_image = app('GenerateComplaintFormQrImage')->execute([
            'area_uuid' => $area_uuid
        ]);

        if ($qr_image['response_code'] != 200) {
            return 'no qr found';
        }

        return Storage::download('/public'.  $qr_image['data']);
    }
}
