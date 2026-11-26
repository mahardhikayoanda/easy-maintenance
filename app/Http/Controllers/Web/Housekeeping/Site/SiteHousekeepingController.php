<?php

namespace App\Http\Controllers\Web\Housekeeping\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Housekeeping\Site\SiteHousekeeping\GridSiteHousekeepingRequest;
use App\Http\Requests\Web\Housekeeping\Site\SiteHousekeeping\RemoveSiteHousekeepingRequest;
use App\Http\Requests\Web\Housekeeping\Site\SiteHousekeeping\UpdateSiteHousekeepingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteHousekeepingController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User */
        $user = Auth::user();

        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '#','name'=>'Site Housekeeping']
        ];
        $housekeeping = app('GetUser')->execute([
            'role_id_in' => [8],
        ]);
        $site = app('GetSite')->execute([
            'site_id_in' => $user->arrayOfSiteAccess(),
        ]);

        return view('housekeeping.site.site_housekeeping.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'housekeeping' => $housekeeping['data'],
            'site' => $site['data'],
        ]);
    }

    public function update(UpdateSiteHousekeepingRequest $request)
    {
        $results = app('UpdateSiteHousekeepingService')->execute($request->all());

        if (isset($results['error']) && $results['error']) {
            return response()->json([
                'message' => $results['message'],
            ], $results['response_code']);
        }

        return response()->json($results);
    }

    public function grid(GridSiteHousekeepingRequest $request)
    {
        /** @var \App\Models\User */
        $user = Auth::user();

        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'site_id_in' => $user->arrayOfSiteAccess(),
            "housekeeping_uuid" => $request->housekeeping_uuid,
            "site_uuid" => $request->site_uuid
        ]);

        $result = app('GetSiteHousekeepingService')->execute($request->all());

        return datatables($result['data'])->skipPaging()
            ->with(["recordsTotal"    => $result['pagination']['total_data'],
            "recordsFiltered" => $result['pagination']['total_data'],
            ])
            ->rawColumns(['action','housekeeping_name','site_name','on_off'])
            ->addColumn('action', function ($row) {
                $action = [
                    (have_permission('site_security_performance_view') and $row->housekeeping->userRole->role_id == 8) ? "<a href='".route('housekeeping.performance', [$row->housekeeping->uuid])."' class='edit dropdown-item'>Performance</a>" : '',
                    (have_permission('site_housekeeping_add_remove_site_housekeeping')) ? " <button data-housekeeping-uuid='".$row->housekeeping->uuid."' data-site-uuid='".$row->site->uuid."' class='delete dropdown-item' >Delete</button>" : ''
                ];
                return generate_action_button($action);
            })
            ->addColumn('housekeeping_name', function ($row) {
                return "<a href='/user/".$row->housekeeping->uuid."/edit'>".$row->housekeeping->name."</a>";
            })
            ->addColumn('site_name', function ($row) {
                return "<a href='/site/".$row->site->uuid."/edit'>".$row->site->name."</a>";
            })
            ->addColumn('on_off', function ($row) {
                return
                '<label class="switch">
                <input type="checkbox" class="available-status" data-housekeeping-uuid='.$row->housekeeping->uuid.' data-site-uuid='.$row->site->uuid.'  '. ( ($row->is_receive_whatsapp_notifications) ? 'checked' : '' ).'>
                <span class="slider round"></span>
                </label>';
            })
            ->toJson();
    }

    public function toggleNotification(Request $request)
    {
        $results = app('ToggleSiteHousekeepingNotificationService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function remove(RemoveSiteHousekeepingRequest $request)
    {
        $results = app('RemoveHSKHousekeepingFromSiteService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }
}
