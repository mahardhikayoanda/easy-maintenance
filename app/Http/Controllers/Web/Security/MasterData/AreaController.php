<?php

namespace App\Http\Controllers\Web\Security\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Security\MasterData\Area\DeleteAreaRequest;
use App\Http\Requests\Web\Security\MasterData\Area\DownloadQrSecurityAreaRequest;
use App\Http\Requests\Web\Security\MasterData\Area\GetAreaRequest;
use App\Http\Requests\Web\Security\MasterData\Area\StoreAreaRequest;
use App\Http\Requests\Web\Security\MasterData\Area\UpdateAreaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AreaController extends Controller
{
    public function index(GetAreaRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/area','name'=>'Security Area']
        ];

        $area_location = app('GetSCRAreaLocationService')->execute([
            'with_pagination' => false,
        ]);

        return view('security.area.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'area_location_filter' => $area_location['data'],
        ]);
    }

    public function list(GetAreaRequest $request)
    {
        $results = app('GetSCRAreaService')->execute($request->all());

        return response()->json($results);
    }

    public function get(Request $request, $uuid = null)
    {
        $results = app('GetSCRAreaService')->execute([
            'area_uuid' => $uuid,
            'search_param' => $request->search_param['term'] ?? null,
        ]);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function create(StoreAreaRequest $request)
    {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/security/master-data/area','name'=>'Security Area'],
                ['link' => '/security/master-data/area/create','name'=>'Create']
            ];

            $site = app('GetSite')->execute([
                'site_id_in' => Auth::user()->arrayOfSiteAccess(),
            ]);

            $area_location = app('GetSCRAreaLocationService')->execute([
                'with_pagination' => false,
            ]);

            return view('security.area.create', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site' => $site['data'],
                'area_location' => $area_location['data'],
        ]);
    }

    public function store(StoreAreaRequest $request)
    {
        $results = app('StoreSCRAreaService')->execute($request->all());

        $alert = (isset($results['error'])) ? 'danger' : 'success';
        if ($results['error'] != null) {
            if ($results['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($results['message'])->toArray());
                throw $error;
            }
        }
        return redirect()->back()->with($alert, $results['message']);
    }

    public function edit(UpdateAreaRequest $request, $uuid)
    {
            $breadcrumb = [
                ['link' => '/','name'=>'Dashboard'],
                ['link' => '/security/master-data/area','name'=>'Security Area'],
                ['link' => '/security/master-data/area/edit','name'=>'Edit']
            ];

            $area = app('GetSCRAreaService')->execute([
                'area_uuid' => $uuid,
                'with' => ['areaLocation']
            ]);

            // return $area['data']->areaLocation->uuid;            

            $area_location = app('GetSCRAreaLocationService')->execute([
                'with_pagination' => false,
            ]);

            return view('security.area.edit', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'area' => $area['data'],
                'area_location' => $area_location['data'],
        ]);
    }
    
    public function update(UpdateAreaRequest $request)
    {
        $results = app('UpdateSCRAreaService')->execute($request->all());

        $alert = (isset($results['error'])) ? 'danger' : 'success';
        if ($results['error'] != null) {
            if ($results['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($results['message'])->toArray());
                throw $error;
            }
        }
        return redirect()->back()->with($alert, $results['message']);
    }

    public function delete(DeleteAreaRequest $request)
    {
        $results = app('DeleteSCRAreaService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function grid(GetAreaRequest $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'area_location_uuid' => $request->area_location_uuid,
            'search_param' => $request->search['value'],
            'with' => ['areaLocation']
        ]);
        $results = app('GetSCRAreaService')->execute($request->all());

        return datatables($results['data'])
            ->skipPaging()
            ->with([
                "recordsTotal"    => $results['pagination']['total_data'],
                "recordsFiltered" => $results['pagination']['total_data'],
                ])
            ->addColumn('area_location_name', function ($row) {
                return $row->areaLocation->name ?? '-';
            })
            ->rawColumns(['action'])
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('security_area_view')) ? array_push($action, "<a href='".route('security.master-data.area.download-qr', [$row->uuid])."' class='dropdown-item' target='_blank'><i class='fa-solid fa-qrcode mr-2'></i> Download QR</a>") : '';
                // (have_permission('area_security_view')) ? array_push($action, "<a href='".route('security.master-data.area.security', [$row->uuid])."' class='dropdown-item'>List Security</a>" ) : null;
                (have_permission('security_area_update')) ? array_push($action, "<a href='/security/master-data/area/edit/".$row->uuid."' class='edit dropdown-item'>Edit</a>") : null;
                (have_permission('security_area_delete')) ? array_push($action, "<button value='$row->uuid' data-version='$row->version' class='delete dropdown-item' >Delete</button>") : null;
                return generate_action_button($action);
            })
            ->toJson();
    }

    public function downloadQR(DownloadQrSecurityAreaRequest $request)
    {
        $qr_image = app('GenerateQrInternalAreaImage')->execute([
            'type' => 'security',
            'area_uuid' => $request->area_uuid
        ]);

        if ($qr_image['response_code'] != 200) {
            return 'no qr found';
        }

        return Storage::download('/public'.  $qr_image['data']);
    }
}
