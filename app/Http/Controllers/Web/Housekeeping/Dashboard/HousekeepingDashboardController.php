<?php

namespace App\Http\Controllers\Web\Housekeeping\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Resources\GetTotalHousekeepingImageSizeResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HousekeepingDashboardController extends Controller
{
    public function index()
    {
        if (have_permission('dashboard_view')) {
            /** @var \App\Models\User */
            $user = Auth::user();

            $breadcrumb = [
                ['link' => '/', 'name' => 'Dashboard'],
                ['link' => '/housekeeping/dashboard', 'name' => 'Housekeeping Dashboard']
            ];

            $site = app('GetSite')->execute([
                'site_id_in' => $user->arrayOfSiteAccess()
            ]);

            return view('housekeeping.dashboard.index', [
                'breadcrumb' => breadcrumb($breadcrumb),
                'site_filter' => $site['data']
            ]);
        }
        return view('errors.403');
    }

    public function siteImageSizes(Request $request)
    {
        if (have_permission('dashboard_view')) {
            $result = app('GetTotalHousekeepingImageSizeService')->execute($request->all());
            $data = GetTotalHousekeepingImageSizeResource::collection($result['data']);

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

    public function housekeepingPerUpkeepSelesai(Request $request)
    {
        if (have_permission('dashboard_view')) {
            $request->merge([
                'filter_type' => $request->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $result = app('HousekeepingPerUpkeepSelesaiChartService')->execute($request->all());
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

    public function totalUpkeepSchedule(Request $request)
    {
        if (have_permission('dashboard_view')) {
            $request->merge([
                'filter_type' => $request->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $result = app('HousekeepingPerUpkeepSelesaiChartService')->execute($request->all());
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

            $result = app('HousekeepingComplaintTotalChartService')->execute($request->all());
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

    public function totalCheckUp(Request $request)
    {
        if (have_permission('dashboard_view')) {
            $request->merge([
                'filter_type' => $request->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $result = app('HousekeepingTotalCheckUpChartService')->execute($request->all());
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
            $result = app('HousekeepingStatisticChartService')->execute($request->all());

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

