<?php

namespace App\Http\Controllers\Web\Security\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Resources\GetTotalSecurityImageSizeResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SecurityDashboardController extends Controller
{
    public function index()
    {
        if (have_permission('dashboard_view')) {
            /** @var \App\Models\User */
            $user = Auth::user();

            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/security/dashboard', 'name' => 'Security Dashboard']
            ];

            $site = app('GetSite')->execute([
                'site_id_in' => $user->arrayOfSiteAccess()
            ]);

            return view('security.dashboard.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_filter' => $site['data']
            ]);
        }
        return view('errors.403');
    }

    public function siteImageSizes(Request $request)
    {
        if (have_permission('dashboard_view')) {

            // if (!Cache::get("get_total_security_image_size")) {
            
                $result = app('GetTotalSecurityImageSizeService')->execute($request->all());
                $data = GetTotalSecurityImageSizeResource::collection($result['data']);

                // Cache::put("get_total_security_image_size", $data, now()->addHours(1));
            // } else {
            //     $data = Cache::get("get_total_security_image_size");
            // }

            return response()->json([
                'success' => true,
                'data' => $data
            ],200);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ], 403);
    }

    public function securityPerPatrolSelesai(Request $request)
    {
        if (have_permission('dashboard_view')) {
            $request->merge([
                'filter_type' => $request->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $result = app('SecurityPerPatrolSelesaiChartService')->execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ], 200);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ], 403);
    }

    public function totalPatrolSchedule(Request $request)
    {
        if (have_permission('dashboard_view')) {
            $request->merge([
                'filter_type' => $request->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $result = app('SecurityPerPatrolSelesaiChartService')->execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ], 200);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ], 403);
    }

    public function totalComplaint(Request $request)
    {
        if (have_permission('dashboard_view')) {
            $request->merge([
                'filter_type' => $request->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $result = app('SecurityComplaintTotalChartService')->execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ], 200);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ], 403);
    }

    public function totalVisitor(Request $request)
    {
        if (have_permission('dashboard_view')) {
            $request->merge([
                'filter_type' => $request->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $result = app('SecurityTotalVisitorChartService')->execute($request->all());
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ], 200);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ], 403);
    }

    public function statistics(Request $request)
    {
        if (have_permission('dashboard_view')) {
            $result = app('SecurityStatisticChartService')->execute($request->all());

            return response()->json([
                'success' => true,
                'data' => $result['data']
            ], 200);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ], 403);
    }
}
