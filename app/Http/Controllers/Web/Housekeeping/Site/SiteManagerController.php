<?php

namespace App\Http\Controllers\Web\Housekeeping\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Housekeeping\Site\SiteManager\GridSiteManagerRequest;
use App\Http\Requests\Web\Housekeeping\Site\SiteManager\UpdateSiteManagerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteManagerController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User */
        $user = Auth::user();

        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '#','name'=>'Site Manager']
        ];
        $manager = app('GetUser')->execute([
            'role_id_in' => [3,4,5]
        ]);
        $site = app('GetSite')->execute([
            'site_id_in' => $user->arrayOfSiteAccess(),
        ]);

        return view('housekeeping.site.site_manager.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'manager' => $manager['data'],
            'site' => $site['data'],
        ]);
    }

    public function update(UpdateSiteManagerRequest $request)
    {
        $results = app('UpdateHSKSiteManagerService')->execute($request->all());

        return $results;
    }

    public function grid(GridSiteManagerRequest $request)
    {
        /** @var \App\Models\User */
        $user = Auth::user();

        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'site_id_in' => $user->arrayOfSiteAccess(),
            "site_manager_uuid" => $request->manager_uuid,
            "site_uuid" => $request->site_uuid
        ]);

        $result = app('GetHSKSiteManagerService')->execute($request->all());

        return datatables($result['data'])->skipPaging()
            ->with(["recordsTotal"    => $result['pagination']['total_data'],
            "recordsFiltered" => $result['pagination']['total_data'],
            ])
            ->rawColumns(['action','manager_name','site_name','on_off'])
            ->addColumn('action', function ($row) {
                $action = [
                    // (have_permission('manager_performance_view') and $row->manager->userRole->role_id == 2) ? "<a href='".route('technician.performance', [$row->manager->uuid])."' class='edit dropdown-item'>Performance</a>" : '',
                    (have_permission('housekeeping_site_manager_add_remove_housekeeping_site_manager')) ? " <button data-manager-uuid='".$row->manager->uuid."' data-site-uuid='".$row->site->uuid."' class='delete dropdown-item' >Delete</button>" : ''
                ];
                return generate_action_button($action);
            })
            ->addColumn('manager_name', function ($row) {
                return "<a href='/user/".$row->manager->uuid."/edit'>".$row->manager->name."</a>";
            })
            ->addColumn('site_name', function ($row) {
                return "<a href='/site/".$row->site->uuid."/edit'>".$row->site->name."</a>";
            })
            ->addColumn('on_off', function ($row) {
                return
                '<label class="switch">
                <input type="checkbox" class="available-status" data-manager-uuid='.$row->manager->uuid.' data-site-uuid='.$row->site->uuid.'  '. ( ($row->is_receive_whatsapp_notifications) ? 'checked' : '' ).'>
                <span class="slider round"></span>
                </label>';
            })
            ->toJson();
    }

    public function list(Request $request)
    {
        $request->merge([
            'with' => ['manager', 'site'],
            'with_pagination' => false,
        ]);
        $results = app('GetHSKSiteManagerService')->execute($request->all());
        return response()->json([
            'success' => true,
            'message' => $results['message'],
            'data' => $results['data']->pluck('manager'),
        ], $results['response_code']);
    }

    public function toggleNotification(Request $request)
    {
        $results = app('ToggleHSKSiteManagerNotificationService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function remove(Request $request)
    {
        $results = app('RemoveHSKManagerFromSiteService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }
}
