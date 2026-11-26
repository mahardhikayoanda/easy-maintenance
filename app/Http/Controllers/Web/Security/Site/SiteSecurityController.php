<?php

namespace App\Http\Controllers\Web\Security\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Security\Site\SiteSecurity\AddSiteSecurityRequest;
use App\Http\Requests\Web\Security\Site\SiteSecurity\GridSiteSecurityRequest;
use App\Http\Requests\Web\Security\Site\SiteSecurity\RemoveSiteSecurityRequest;
use App\Http\Requests\Web\Security\Site\SiteSecurity\ToggleSiteSecurityRequest;
use App\Http\Requests\Web\Security\Site\SiteSecurity\UpdateSiteSecurityRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteSecurityController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User */
        $user = Auth::user();

        $breadcrumb = [
            ['link' => '/','name'=>'Dashboard'],
            ['link' => '#','name'=>'Site Security']
        ];
        $security = app('GetUser')->execute([
            'role_id_in' => [7]
        ]);
        $site = app('GetSite')->execute([
            'site_id_in' => $user->arrayOfSiteAccess(),
        ]);

        return view('security.site.site_security.index', [
            'breadcrumb' => breadcrumb($breadcrumb),
            'security' => $security['data'],
            'site' => $site['data'],
        ]);
    }

    public function add(AddSiteSecurityRequest $request)
    {
        $input_dto = [
            'security_uuid' => $request->security_uuid,
            'site_uuid' => $request->site_uuid
        ];
        $result = app('AddSCRSiteSecurityService')->execute($input_dto);
        return response()->json([
            'success' => $result['error'] ? false : true,
            'message' => $result['message']
        ], $result['response_code']);
    }

    public function remove(RemoveSiteSecurityRequest $request)
    {
        $input_dto = [
            'security_uuid' => $request->security_uuid,
            'site_uuid' => $request->site_uuid
        ];
        $result = app('RemoveSCRSecurityFromSiteService')->execute($input_dto);
        return response()->json([
            'success' => true,
            'message' => $result['message']
        ], $result['response_code']);
    }

    public function grid(GridSiteSecurityRequest $request)
    {
        /** @var \App\Models\User */
        $user = Auth::user();

        $request->merge([
            'per_page' => $request->length,
            'page' => $request->start/$request->length + 1,
            'with_pagination' => true,
            'site_id_in' => $user->arrayOfSiteAccess(),
            'site_security_uuid' => $request->security_uuid,
            'site_uuid' => $request->site_uuid,
        ]);

        $result = app('GetSiteSecurityService')->execute($request->all());

        return datatables($result['data'])->skipPaging()
            ->with(["recordsTotal"    => $result['pagination']['total_data'],
            "recordsFiltered" => $result['pagination']['total_data'],
            ])
            ->rawColumns(['action','security_name','site_name','on_off'])
            ->addColumn('action', function ($row) {
                $action = [
                    (have_permission('site_security_performance_view') and $row->security->userRole->role_id == 7) ? "<a href='".route('security.performance', [$row->security->uuid])."' class='edit dropdown-item'>Performance</a>" : '',
                    (have_permission('assign_site_technician_add_remove_site_technician')) ? " <button value='".$row->security->uuid."*".$row->site->uuid."' class='delete dropdown-item' >Delete</button>" : ''
                ];
                return generate_action_button($action);
            })
            ->addColumn('security_name', function ($row) {
                return "<a href='/user/".$row->security->uuid."/edit'>".$row->security->name."</a>";
            })
            ->addColumn('site_name', function ($row) {
                return "<a href='/site/".$row->site->uuid."/edit'>".$row->site->name."</a>";
            })
            ->addColumn('on_off', function ($row) {
                return
                '<label class="switch">
                <input type="checkbox" class="available-status" data-security-uuid='.$row->security->uuid.' data-site-uuid='.$row->site->uuid.'  '. ( ($row->is_receive_whatsapp_notifications) ? 'checked' : '' ).'>
                <span class="slider round"></span>
                </label>';
            })
            ->toJson();
    }

    public function toggleNotification(ToggleSiteSecurityRequest $request)
    {
        $results = app('ToggleSiteSecurityNotificationService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }
}
