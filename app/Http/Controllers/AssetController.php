<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SiteAssetExport;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function index()
    {
        if (have_permission('aset_view')) {

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/asset','name'=>'Aset']
            ];

            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            $asset_category = app('GetAssetCategory')->execute([]);
            $asset_brand = app('GetAssetBrand')->execute([]);

            return view('asset.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_filter' => $site['data'],
                'asset_category_filter' => $asset_category['data'],
                'asset_brand_filter' => $asset_brand['data'],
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
        if (have_permission('aset_create')) {

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/asset','name'=>'Aset'],
                ['link' => '/asset/create','name'=>'Create']
            ];
            $asset_brand = app('GetAssetBrand')->execute([]);
            $asset_category = app('GetAssetCategory')->execute([]);
            $asset_sub_category = app('GetAssetSubCategory')->execute([]);
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            $handling_type_template = app('GetHandlingTypeTemplate')->execute([]);

            return view('asset.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'asset_brand' => $asset_brand['data'],
                'asset_category' => $asset_category['data'],
                'asset_sub_category' => $asset_sub_category['data'],
                'site' => $site['data'],
                'handling_type_template' => $handling_type_template['data']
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
        if (have_permission('aset_create')) {
           $result = app('StoreSiteAsset')->execute([
                'site_uuid' => $request->site_uuid,
                'asset_brand_uuid' => $request->asset_brand_uuid,
                'asset_category_uuid' => $request->asset_category_uuid,
                'asset_sub_category_uuid' => $request->asset_sub_category_uuid ?? null,
                'handling_type_template_uuid' => -99,
                'asset_type' => $request->asset_type,
                'name' => $request->name,
                'code' => $request->code ?? null,
                'description' => $request->description?? null,
                'capacity' => $request->capacity?? null,
                'serial_number' => $request->serial_number?? null,
                'asset_location' => $request->asset_location,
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
        if (have_permission('aset_view')) {
            $asset = app('GetSiteAsset')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'asset_uuid' => $uuid,
                'area_uuid' => $request->area_uuid ?? null,
                'site_uuid' => $request->site_uuid ?? null,
                'search_param' => $request->search_param['term'] ?? null
            ]);
            return response()->json([
                'success' => true,
                'data' =>$asset['data']
            ],200);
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
        if (have_permission('aset_edit')) {
            $asset = app('GetSiteAsset')->execute([
                'site_asset_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($asset['data']))
            return view('errors.404');


            $asset_brand = app('GetAssetBrand')->execute([]);
            $asset_category = app('GetAssetCategory')->execute([]);
            $asset_sub_category = app('GetAssetSubCategory')->execute([
                'asset_category_uuid' => $asset['data']->assetCategory->uuid
            ]);
            $site = app('GetSite')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);
            $handling_type_template = app('GetHandlingTypeTemplate')->execute([]);

            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/asset','name'=>'Asset'],
                ['link' => "/asset/$uuid/edit",'name'=>'Edit']
            ];
            return view('asset.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'asset' => $asset['data'],
                'asset_brand' => $asset_brand['data'],
                'asset_sub_category' => $asset_sub_category['data'],
                'asset_category' => $asset_category['data'],
                'site' => $site['data'],
                'handling_type_template' => $handling_type_template['data']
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
        if (have_permission('aset_edit')) {

            $asset = app('GetSiteAsset')->execute([
                'site_asset_uuid' => $uuid,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            if (empty($asset['data']))
            return view('errors.404');

             $result = app('UpdateSiteAsset')->execute([
                'site_asset_uuid' => $uuid,
                'site_uuid' => $request->site_uuid,
                'asset_brand_uuid' => $request->asset_brand_uuid,
                'asset_category_uuid' => $request->asset_category_uuid,
                'asset_sub_category_uuid' => $request->asset_sub_category_uuid ?? null,
                'handling_type_template_uuid' => -99,
                'asset_type' => $request->asset_type,
                'name' => $request->name,
                'code' => $request->code ?? null,
                'description' => $request->description?? null,
                'capacity' => $request->capacity?? null,
                'serial_number' => $request->serial_number?? null,
                'asset_location' => $request->asset_location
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
        if (have_permission('aset_delete')) {
            DB::beginTransaction();
            try {
                $asset = app('GetSiteAsset')->execute([
                    'site_asset_uuid' => $uuid,
                    'site_id_in' => auth()->user()->arrayOfSiteAccess()
                ]);

                if (empty($asset['data']))
                return view('errors.404');

                $input_dto = [
                    'site_asset_uuid' => $uuid
                ];
                app('DeleteSiteAsset')->execute($input_dto,true);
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

    public function export (Request $req)
    {
        $dto = [
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'site_uuid' => $req->site_uuid ?? null,
            'asset_category_uuid' => $req->asset_category_uuid ?? null,
            'asset_sub_category_uuid' => $req->asset_sub_category_uuid ?? null,
            'asset_brand_uuid' => $req->asset_brand_uuid ?? null
        ];

        $asset = app('GetSiteAsset')->execute($dto);

        // Excel::store(new SiteAssetExport($asset['data']), 'site-assets.xlsx', 'public');
        ob_end_clean();
        return Excel::download(new SiteAssetExport($asset['data']), 'site-assets.xlsx');
    }

    /**
    * Display a listing of the resource in datatable formats.
    *
    * @return \Illuminate\Http\Response
    */
    public function grid(Request $request)
    {
        if (have_permission('aset_view')) {

            $request->merge([
                'per_page' => $request->length,
                'page' => $request->start/$request->length + 1,
                'with_pagination' => true,
                'search_param' => $request->search['value'],
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $asset = app('GetSiteAsset')->execute($request->all());

            return datatables($asset['data'])->skipPaging()
            ->with([
                "recordsTotal"    => $asset['pagination']['total_data'],
                "recordsFiltered" => $asset['pagination']['total_data'],
                ])
                ->rawColumns(['action'])
                ->addColumn('action', function ($row) {
                    $action = [];
                    // (have_permission('pengecekan_aset_view') and $row->handling_type_template_id == -98) ? array_push($action, "<a href='".route('site-asset-handling-type', [$row->uuid])."' class='edit dropdown-item'>Daftar Pengecekan</a>" ) : null;
                    (have_permission('gambar_aset_view')) ? array_push($action, "<a href='".route('site-asset-image', [$row->uuid])."' class='edit dropdown-item'>Gambar</a>" ) : null;
                    (have_permission('file_aset_view')) ? array_push($action, "<a href='".route('site-asset-file', [$row->uuid])."' class='edit dropdown-item'>File</a>" ) : null;
                    (have_permission('aset_view')) ? array_push($action, "<a href='".route('asset.history', [$row->uuid])."' class='edit dropdown-item'>History</a>" ) : null;
                    (have_permission('jadwal_maintenance_create')) ? array_push($action, "<a href='".
                        route('maintenance-schedule.create', ['site_uuid' => $row->site->uuid, 'site_asset_uuid' => $row->uuid]).
                        "' class='edit dropdown-item'>Create Schedule</a>" ) : null;
                    (have_permission('aset_edit')) ? array_push($action, "<a href='".route('asset.edit', [$row->uuid])."' class='edit dropdown-item'>Edit</a>" ) : null;
                    (have_permission('aset_delete')) ? array_push($action, "<button value='$row->uuid' class='delete dropdown-item' >Delete</button>") : null;
                    return "<div class='row'><a href='/asset/qr-code/$row->uuid' target='_blank' class='btn btn-default btn-sm mr-1'><i class='fa-solid fa-qrcode'></i></a>". generate_action_button($action)."</div>";
                })
                ->addColumn('asset_brand_name', function ($row) {
                    return $row->assetBrand->name ?? null;
                })
                ->addColumn('asset_category_name', function ($row) {
                    return $row->assetCategory->name ?? null;
                })
                ->addColumn('asset_sub_category_name', function ($row) {
                    return $row->assetSubCategory->name ?? null;
                })
                ->addColumn('handling_type_template', function ($row) {
                    if (isset($row->handlingTypeTemplate)) {
                        return $row->handlingTypeTemplate->name;
                    } elseif ($row->handling_type_template_id == -99) {
                        return 'kategori';
                    } elseif ($row->handling_type_template_id == -98) {
                        return 'Custom';
                    }
                })
                ->toJson();
            }

            return response()->json([
                'success' => false
            ],403);
        }

        public function getQrCode($site_asset_uuid)
        {
            $qr_image = app('GenerateQrImage')->execute([
                'site_asset_uuid' => $site_asset_uuid
            ]);

            if ($qr_image['response_code'] != 200) {
                return 'no qr found';
            }

            return Storage::download('/public'.  $qr_image['data']);
        }

    }
