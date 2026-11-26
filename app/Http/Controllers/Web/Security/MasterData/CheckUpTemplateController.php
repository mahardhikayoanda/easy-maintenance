<?php

namespace App\Http\Controllers\Web\Security\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Security\MasterData\CheckUpTemplate\DeleteCheckUpTemplateRequest;
use App\Http\Requests\Web\Security\MasterData\CheckUpTemplate\GetCheckUpTemplateRequest;
use App\Http\Requests\Web\Security\MasterData\CheckUpTemplate\StoreCheckUpTemplateRequest;
use App\Http\Requests\Web\Security\MasterData\CheckUpTemplate\UpdateCheckUpTemplateRequest;
use Illuminate\Http\Request;

class CheckUpTemplateController extends Controller
{
    public function index(GetCheckUpTemplateRequest $request)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/check-up-template','name'=>'Template Pengecekan']
        ];

        $site = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        return view('security.master_data.check_up_template.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'site_filter' => $site['data'],
        ]);
    }

    public function show(GetCheckUpTemplateRequest $request, $uuid)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/check-up-template','name'=>'Template Pengecekan'],
            ['link' => '/security/master-data/check-up-template/'.$uuid,'name'=>'Detail']
        ];

        $check_up_template = app('GetSCRCheckUpTemplateService')->execute([
            'check_up_template_uuid' => $uuid,
            'with' => ['checkUpTemplateItems.checkUpItem'],
        ]);

        return view('security.master_data.check_up_template.show', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'check_up_template' => $check_up_template['data'],
        ]);
    }

    public function create(GetCheckUpTemplateRequest $request) 
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/check-up-template','name'=>'Template Pengecekan'],
            ['link' => '/security/master-data/check-up-template/create','name'=>'Create']
        ];
        
        $sites   = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        $available_check_up_items = app('GetSCRCheckUpItemService')->execute([
            'status' => 'active',
            'with' => ['checkUpItemConditions'],
            'area_uuid' => $request->area_uuid ?? null,
        ]);

        return view('security.master_data.check_up_template.create', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'sites' => $sites['data'],
            'available_check_up_items' => $available_check_up_items['data'],
        ]);
    }

    public function store(StoreCheckUpTemplateRequest $request)
    {
        $results = app('CreateSCRCheckUpTemplateService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function edit(GetCheckUpTemplateRequest $request, $uuid)
    {
        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '/security/master-data/check-up-template','name'=>'Template Pengecekan'],
            ['link' => '/security/master-data/check-up-template/'.$uuid.'/edit','name'=>'Edit']
        ];

        $check_up_template = app('GetSCRCheckUpTemplateService')->execute([
            'check_up_template_uuid' => $uuid,
            'with' => ['checkUpTemplateItems.checkUpItem', 'site', 'areaLocation', 'area', 'checkUpTemplateItems.checkUpItem.checkUpItemConditions'],
        ]);

        $sites = app('GetSite')->execute([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        $area_locations = app('GetSCRAreaLocationService')->execute([
            'with_pagination' => false,
            'site_uuid' => $check_up_template['data']->site->uuid,
        ]);

        $areas = app('GetSCRAreaService')->execute([
            'with_pagination' => false,
            'area_location_uuid' => $check_up_template['data']->areaLocation->uuid,
        ]);

        $available_check_up_items = app('GetSCRCheckUpItemService')->execute([
            'status' => 'active',
            'with' => ['checkUpItemConditions'],
            'area_uuid' => $check_up_template['data']->area->uuid,
        ]);

        return view('security.master_data.check_up_template.edit', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'check_up_template' => $check_up_template['data'],
            'sites' => $sites['data'],
            'area_locations' => $area_locations['data'],
            'areas' => $areas['data'],
            'available_check_up_items' => $available_check_up_items['data'],
        ]);
    }

    public function update(UpdateCheckUpTemplateRequest $request)
    {
        $results = app('EditSCRCheckUpTemplateService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function delete(DeleteCheckUpTemplateRequest $request)
    {
        $results = app('RemoveSCRCheckUpTemplateService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }


    public function grid(GetCheckUpTemplateRequest $request)
    {
        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'with' => ['site', 'areaLocation', 'area'],
            'search_param' => $request->search['value'],
            'site_uuid' => $request->site_uuid,
            'area_location_uuid' => $request->area_location_uuid,
            'area_uuid' => $request->area_uuid,
            'status' => $request->status,
        ]);
        $results = app('GetSCRCheckUpTemplateService')->execute($request->all());

        return datatables($results['data'])->skipPaging()
            ->with(["recordsTotal"    => $results['pagination']['total_data'],
            "recordsFiltered" => $results['pagination']['total_data'],
            ])
            ->rawColumns(['action'])
            ->addColumn('site_name', function ($row) {
                return $row->site->name ?? '-';
            })
            ->addColumn('area_location_name', function ($row) {
                return $row->areaLocation->name ?? '-';
            })
            ->addColumn('area_name', function ($row) {
                return $row->area->name ?? '-';
            })
            ->addColumn('action', function ($row) {
                $action = [];
                (have_permission('security_check_up_template_update')) ? array_push($action, "<a href='".route('security.master-data.check-up-template.edit', [$row->uuid])."' class='edit dropdown-item'>Edit</a>") : null;
                (have_permission('security_check_up_template_delete')) ? array_push($action, "<button value='$row->uuid' data-version='$row->version' class='delete dropdown-item' >Delete</button>") : null;
                return generate_action_button($action);
            })
            ->toJson();
    }
}
