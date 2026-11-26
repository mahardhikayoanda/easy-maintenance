<?php

namespace App\Http\Controllers\Web\Housekeeping\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Housekeeping\MasterData\AreaLocation\DeleteAreaLocationRequest;
use App\Http\Requests\Web\Housekeeping\MasterData\AreaLocation\StoreAreaLocationRequest;
use App\Http\Requests\Web\Housekeeping\MasterData\AreaLocation\UpdateAreaLocationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AreaLocationController extends Controller
{
    public function index()
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/housekeeping/master-data/area/location','name'=>'Housekeeping Area Location']
        ];

        $site = app('GetSite')->execute([
            'site_id_in' => Auth::user()->arrayOfSiteAccess()
        ]);

        return view('housekeeping.area_location.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'site_filter' => $site['data'],
        ]);
    }

    public function get(Request $request, $uuid = null)
    {
        $results = app('GetHSKAreaLocationService')->execute([
            'area_location_uuid' => $uuid,
            'search_param' => $request->search_param['term'] ?? null,
            'site_uuid' => $request->site_uuid ?? null
        ]);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function create()
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/housekeeping/master-data/area/location','name'=>'Housekeeping Area Location'],
            ['link' => '/housekeeping/master-data/area/location/create','name'=>'Create']
        ];

        $site = app('GetSite')->execute([
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
        ]);

        return view('housekeeping.area_location.create', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'site' => $site['data'],
        ]);
    }

    public function edit($uuid)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/housekeeping/master-data/area/location','name'=>'Housekeeping Area Location'],
            ['link' => '/housekeeping/master-data/area/location/edit','name'=>'Edit']
        ];

        $area_location = app('GetHSKAreaLocationService')->execute([
            'area_location_uuid' => $uuid,
            'with' => ['site']
        ]);

        $site = app('GetSite')->execute([
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
        ]);

        return view('housekeeping.area_location.edit', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'area_location' => $area_location['data'],
            'site' => $site['data'],
        ]);
    }

    public function grid(Request $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'search_param' => $request->search['value'],
            'site_id_in' => Auth::user()->arrayOfSiteAccess(),
            'site_uuid' => $request->site_uuid,
            'with' => ['site'],
        ]);
        $result = app('GetHSKAreaLocationService')->execute($request->all());

        return datatables($result['data'])
        ->skipPaging()
        ->with([
            "recordsTotal" => $result['pagination']['total_data'],
            "recordsFiltered" => $result['pagination']['total_data'],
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
            (have_permission('housekeeping_area_location_update')) ? array_push($action, "<a href='/housekeeping/master-data/area/location/edit/".$row->uuid."' class='edit dropdown-item'>Edit</a>") : null;
            (have_permission('housekeeping_area_location_delete')) ? array_push($action, "<button value='$row->uuid' data-version='$row->version' class='delete dropdown-item' >Delete</button>") : null;
            return generate_action_button($action);
        })
        ->toJson();
    }

    public function list(Request $request) {
        $results = app('GetHSKAreaLocationService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function store(StoreAreaLocationRequest $request)
    {
        $result = app('StoreHSKAreaLocationService')->execute($request->all());

        $alert = (isset($result['error'])) ? 'danger' : 'success';
        if ($result['error'] != null) {
            if ($result['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                throw $error;
            }
        }
        return redirect()->back()->with($alert, $result['message']);
    }

    public function update(UpdateAreaLocationRequest $request, $uuid)
    {
        $result = app('UpdateHSKAreaLocationService')->execute($request->all());

        $alert = (isset($result['error'])) ? 'danger' : 'success';
        if ($result['error'] != null) {
            if ($result['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                throw $error;
            }
        }
        return redirect()->back()->with($alert, $result['message']);
    }

    public function delete(DeleteAreaLocationRequest $request, $uuid)
    {
        $result = app('DeleteHSKAreaLocationService')->execute($request->all());
        return response()->json([
            'success' => $result['error'] ? false : true,
            'message' => $result['message']
        ], $result['response_code']);
    }
}
