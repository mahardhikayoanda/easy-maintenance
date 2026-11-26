<?php

namespace App\Http\Controllers\Web\Housekeeping\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Housekeeping\MasterData\Area\DeleteAreaRequest;
use App\Http\Requests\Web\Housekeeping\MasterData\Area\DownloadQrHousekeepingAreaRequest;
use App\Http\Requests\Web\Housekeeping\MasterData\Area\StoreAreaRequest;
use App\Http\Requests\Web\Housekeeping\MasterData\Area\UpdateAreaRequest;
use App\Http\Requests\Web\Housekeeping\MasterData\Area\GetAreaRequest;
use Illuminate\Support\Facades\Storage;

class AreaController extends Controller
{
    public function index(GetAreaRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/housekeeping/master-data/area','name'=>'Housekeeping Area']
        ];

        $area_location = app('GetHSKAreaLocationService')->execute([
            'with_pagination' => false,
        ]);

        return view('housekeeping.area.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'area_location_filter' => $area_location['data'],
        ]);
    }

    public function get(GetAreaRequest $request, $uuid = null)
    {
        $results = app('GetHSKAreaService')->execute([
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
            ['link' => '/housekeeping/master-data/area','name'=>'Housekeeping Area'],
            ['link' => '/housekeeping/master-data/area/create','name'=>'Create']
        ];

        $area_location = app('GetHSKAreaLocationService')->execute([
            'with_pagination' => false,
        ]);

        return view('housekeeping.area.create', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'area_location' => $area_location['data'],
        ]);
    }

    public function edit(GetAreaRequest $request, $uuid)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/housekeeping/master-data/area','name'=>'Housekeeping Area'],
            ['link' => '/housekeeping/master-data/area/edit','name'=>'Edit']
        ];

        $area = app('GetHSKAreaService')->execute([
            'area_uuid' => $uuid,
            'with' => ['areaLocation']
        ]);

        $area_location = app('GetHSKAreaLocationService')->execute([
            'area_location_uuid' => $area['data']->area_location_uuid,
            'with_pagination' => false,
        ]);

        return view('housekeeping.area.edit', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'area' => $area['data'],
            'area_location' => $area_location['data'],
        ]);
    }

    public function grid(GetAreaRequest $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'area_location_uuid' => $request->area_location_uuid,
            'search_param' => $request->search['value'],
            'with' => ['areaLocation'],
        ]);
        $results = app('GetHSKAreaService')->execute($request->all());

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
            (have_permission('housekeeping_area_view')) ? array_push($action, "<a href='".route('housekeeping.master-data.area.download-qr', [$row->uuid])."' class='dropdown-item' target='_blank'><i class='fa-solid fa-qrcode mr-2'></i> Download QR</a>") : '';
            // (have_permission('area_housekeeping_view')) ? array_push($action, "<a href='".route('housekeeping.master-data.area.housekeeping', [$row->uuid])."' class='dropdown-item'>List Housekeeping</a>" ) : null;
            (have_permission('housekeeping_area_update')) ? array_push($action, "<a href='/housekeeping/master-data/area/edit/".$row->uuid."' class='edit dropdown-item'>Edit</a>") : null;
            (have_permission('housekeeping_area_delete')) ? array_push($action, "<button value='$row->uuid' data-version='$row->version' class='delete dropdown-item' >Delete</button>") : null;
            return generate_action_button($action);
        })
        ->toJson();
    }

    public function list(GetAreaRequest $request)
    {
        $results = app('GetHSKAreaService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function store(StoreAreaRequest $request)
    {
        $result = app('StoreHSKAreaService')->execute($request->all());

        $alert = (isset($result['error'])) ? 'danger' : 'success';
        if ($result['error'] != null) {
            if ($result['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                throw $error;
            }
        }
        return redirect()->back()->with($alert, $result['message']);
    }

    public function update(UpdateAreaRequest $request, $uuid)
    {
        $result = app('UpdateHSKAreaService')->execute($request->all());


        $alert = (isset($result['error'])) ? 'danger' : 'success';
        if ($result['error'] != null) {
            if ($result['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($result['message'])->toArray());
                throw $error;
            }
        }
        return redirect()->back()->with($alert, $result['message']);
    }

    public function delete(DeleteAreaRequest $request, $uuid)
    {
        $result = app('DeleteHSKAreaService')->execute($request->all());
        return response()->json([
            'success' => $result['error'] ? false : true,
            'message' => $result['message']
        ], $result['response_code']);
    }

    public function downloadQR(DownloadQrHousekeepingAreaRequest $request)
    {
        $qr_image = app('GenerateQrInternalAreaImage')->execute([
            'type' => 'housekeeping',
            'area_uuid' => $request->area_uuid
        ]);

        if ($qr_image['response_code'] != 200) {
            return 'no qr found';
        }

        return Storage::download('/public'.  $qr_image['data']);
    }
}
