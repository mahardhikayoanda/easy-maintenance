<?php

namespace App\Http\Controllers\Web\Security\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Security\MasterData\CheckUpItem\DeleteCheckUpItemRequest;
use App\Http\Requests\Web\Security\MasterData\CheckUpItem\GetCheckUpItemRequest;
use App\Http\Requests\Web\Security\MasterData\CheckUpItem\StoreCheckUpItemRequest;
use App\Http\Requests\Web\Security\MasterData\CheckUpItem\UpdateCheckUpItemRequest;
use Illuminate\Http\Request;

class CheckUpItemController extends Controller
{
    public function index(GetCheckUpItemRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/check-up-item','name'=>'Item Pengecekan']
        ];

        $site = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        return view('security.master_data.check_up_item.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'site_filter' => $site['data'],
        ]);
    }

    public function show(GetCheckUpItemRequest $request, $uuid)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/check-up-item','name'=>'Item Pengecekan'],
            ['link' => '/security/master-data/check-up-item/'.$uuid,'name'=>'Detail']
        ];

        return view('security.master_data.check_up_item.show', [
            'breadcrumb' => breadcrumb($breadcrumb),
            // Data will be loaded when model is implemented
        ]);
    }

    public function create (GetCheckUpItemRequest $request) {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/check-up-item','name'=>'Item Pengecekan'],
            ['link' => '/security/master-data/check-up-item/create','name'=>'Create']
        ];
        
        // $sites = app('GetSite')->execute([
        //     'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        // ]);
        $areas = app('GetSCRAreaService')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        return view('security.master_data.check_up_item.create', [
            'breadcrumb' => breadcrumb($breadcrumb),
            // 'sites' => $sites['data'],
            'areas' => $areas['data'],
        ]);
    }

    public function store(StoreCheckUpItemRequest $request)
    {
        $results = app('CreateSCRCheckUpItemService')->execute($request->all());

        $alert = (isset($results['error'])) ? 'danger' : 'success';
        if ($results['error'] != null) {
            if ($results['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($results['message'])->toArray());
                throw $error;
            } else {
                return redirect()->back()->withInput()->with( $alert , $results['message'] );
            }
        }
        return redirect()->back()->with($alert, $results['message']);
    }

    public function edit(GetCheckUpItemRequest $request, $uuid)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/check-up-item','name'=>'Item Pengecekan'],
            ['link' => '/security/master-data/check-up-item/'.$uuid.'/edit','name'=>'Edit']
        ];

        $check_up_item = app('GetSCRCheckUpItemService')->execute([
            'check_up_item_uuid' => $uuid,
            'with' => ['checkUpItemConditions','checkUpItemAreas.area.areaLocation.site'],
        ]);

        $sites = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        // $areas = [];

        // if (isset($check_up_item['data']->checkUpItemAreas->first()->area->areaLocation->site->uuid)) {
        //      $areas_data = app('GetSCRAreaService')->execute([
        //         'site_uuid' => $check_up_item['data']->checkUpItemAreas->first()->area->areaLocation->site->uuid
        //     ]);

        //     $areas = $areas_data['data'] ?? [];
        // }

        $areas = [
            'data' => []
        ];

        if (null !== $check_up_item['data']->checkUpItemAreas->first()) {
            $areas = app('GetSCRAreaService')->execute([
                'site_uuid' => $check_up_item['data']->checkUpItemAreas->first()->area->areaLocation->site->uuid
            ]);
        } else {
            $areas = app('GetSCRAreaService')->execute([
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            ]);
        }

        return view('security.master_data.check_up_item.edit', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'check_up_item' => $check_up_item['data'],
            'sites' => $sites['data'],
            'areas' => $areas['data']
        ]);
    }

    public function update(UpdateCheckUpItemRequest $request)
    {
        $results = app('EditSCRCheckUpItemService')->execute($request->all());

        $alert = (isset($results['error'])) ? 'danger' : 'success';
        if ($results['error'] != null) {
            if ($results['response_code'] == 422) {
                $error = \Illuminate\Validation\ValidationException::withMessages(collect($results['message'])->toArray());
                throw $error;
            }
        }
        return redirect()->back()->with($alert, $results['message']);
    }

    public function delete(DeleteCheckUpItemRequest $request)
    {
        $results = app('RemoveSCRCheckUpItemService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function grid(GetCheckUpItemRequest $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'with' => ['checkUpItemConditions'],
            'search_param' => $request->search['value'],
            'status' => $request->status,
        ]);
        $results = app('GetSCRCheckUpItemService')->execute($request->all());

        return datatables($results['data'])->skipPaging()
            ->with(["recordsTotal"    => $results['pagination']['total_data'],
            "recordsFiltered" => $results['pagination']['total_data'],
            ])
            ->rawColumns(['action', 'check_up_item_conditions'])
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('security_check_up_item_update')) ? array_push($action, "<a href='".route('security.master-data.check-up-item.edit', [$row->uuid])."' class='edit dropdown-item'>Edit</a>") : null;
                (have_permission('security_check_up_item_delete')) ? array_push($action, "<button value='$row->uuid' data-version='$row->version' class='delete dropdown-item' >Delete</button>") : null;
                return generate_action_button($action);
            })
            ->toJson();
    }

    public function list(GetCheckUpItemRequest $request)
    {
        $results = app('GetSCRCheckUpItemService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }
}
