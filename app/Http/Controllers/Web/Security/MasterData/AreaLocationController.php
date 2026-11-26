<?php

namespace App\Http\Controllers\Web\Security\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Security\MasterData\AreaLocation\DeleteAreaLocationRequest;
use App\Http\Requests\Web\Security\MasterData\AreaLocation\GetAreaLocationRequest;
use App\Http\Requests\Web\Security\MasterData\AreaLocation\StoreAreaLocationRequest;
use App\Http\Requests\Web\Security\MasterData\AreaLocation\UpdateAreaLocationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AreaLocationController extends Controller
{
    public function index(GetAreaLocationRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/area/location','name'=>'Security Area Location']
        ];

        $site = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        return view('security.area_location.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'site_filter' => $site['data'],
        ]);
    }

    public function list(GetAreaLocationRequest $request)
    {
        $results = app('GetSCRAreaLocationService')->execute($request->all());

        return response()->json($results);
    }

    public function get(Request $request, $uuid = null)
    {
        $results = app('GetSCRAreaLocationService')->execute([
            'area_location_uuid' => $uuid,
            'search_param' => $request->search_param['term'] ?? null,
        ]);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function create(StoreAreaLocationRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/area/location','name'=>'Security Area Location'],
            ['link' => '/security/master-data/area/location/create','name'=>'Create']
        ];

        $site = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        return view('security.area_location.create', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'site' => $site['data'],
        ]);
    }

    public function store(StoreAreaLocationRequest $request)
    {
        $results = app('StoreSCRAreaLocationService')->execute($request->all());

        $alert = (isset($results['error'])) ? 'danger' : 'success';
        if ($results['error'] != null) {
            if ($results['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($results['message'])->toArray());
                throw $error;
            }
        }
        return redirect()->back()->with($alert, $results['message']);
    }

    public function edit(Request $request, $uuid)
    {
        $area_location = app('GetSCRAreaLocationService')->execute([
            'area_location_uuid' => $uuid,
            'with' => 'site',
        ]);

        $site = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/area/location','name'=>'Security Area Location'],
            ['link' => '/security/master-data/area/location/edit/'.$uuid,'name'=>'Edit']
        ];

        return view('security.area_location.edit', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'area_location' => $area_location['data'],
            'site' => $site['data'],
        ]);
    }

    public function update(UpdateAreaLocationRequest $request)
    {
        $results = app('UpdateSCRAreaLocationService')->execute($request->all());

        $alert = (isset($results['error'])) ? 'danger' : 'success';
        if ($results['error'] != null) {
            if ($results['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($results['message'])->toArray());
                throw $error;
            }
        }

        return redirect()->back()->with($alert, $results['message']);
    }

    public function delete(DeleteAreaLocationRequest $request, $uuid)
    {
        $result = app('DeleteSCRAreaLocationService')->execute($request->all());

        return response()->json([
                'success' => $result['error'] ? false : true,
                'message' => $result['message']
            ], $result['response_code']);
    }

    public function grid(GetAreaLocationRequest $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'with' => 'site',
            'search_param' => $request->search['value'],
            'site_uuid' => $request->site_uuid,
        ]);
        $results = app('GetSCRAreaLocationService')->execute($request->all());

        return datatables($results['data'])->skipPaging()
            ->with(["recordsTotal"    => $results['pagination']['total_data'],
            "recordsFiltered" => $results['pagination']['total_data'],
            ])
            ->addColumn('site_name', function ($row) {
                return $row->site?->name ?? '-';
            })
            ->addColumn('areas_count', function ($row) {
                return $row->areas?->count() ?? 0;
            })
            ->rawColumns(['action'])
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('security_area_location_update')) ? array_push($action, "<a href='/security/master-data/area/location/edit/".$row->uuid."' class='edit dropdown-item'>Edit</a>") : null;
                (have_permission('security_area_location_delete')) ? array_push($action, "<button value='$row->uuid' data-version='$row->version' class='delete dropdown-item' >Delete</button>") : null;
                return generate_action_button($action);
            })
            ->toJson();
    }
}
