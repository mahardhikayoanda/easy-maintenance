<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Report\HousekeepingAktifPerUpkeepSelesaiRequest;
use App\Http\Requests\Api\Report\SecurityAktifPerPatrolSelesaiRequest;
use App\Http\Requests\Api\Report\TeknisiAktifPerMaintenanceSelesaiRequest;
use Illuminate\Http\Request;

class DashboardReportController extends Controller
{
    public function teknisiAktifPerMaintenanceSelesai (TeknisiAktifPerMaintenanceSelesaiRequest $req) {
        if (have_permission('manager_mobile_access')) {
            $req->merge([
                'filter_type' => $req->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);


            $result = app('TeknisiPerMAintenanceSelesaiChart')->execute($req->all());
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ],200);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ],403);
    }

    public function securityAktifPerPatrolSelesai (SecurityAktifPerPatrolSelesaiRequest $req) {
        if (have_permission('manager_mobile_access')) {
            $req->merge([
                'filter_type' => $req->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $result = app('SecurityPerPatrolSelesaiChartService')->execute($req->all());
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ],200);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ],403);
    }

    public function housekeepingAktifPerUpkeepSelesai (HousekeepingAktifPerUpkeepSelesaiRequest $req) {
        if (have_permission('manager_mobile_access')) {
            $req->merge([
                'filter_type' => $req->filter_type ?? null,
                'site_id_in' => auth()->user()->arrayOfSiteAccess()
            ]);

            $result = app('HousekeepingPerUpkeepSelesaiChartService')->execute($req->all());
            return response()->json([
                'success' => true,
                'data' => $result['data']
            ],200);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ],403);
    }

    public function securityStatisticChart(Request $req) {
        if (have_permission('manager_mobile_access')) {
            $result = app('HousekeepingStatisticChartService')->execute($req->all());
            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'pagination' => $result['pagination']

            ],200);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ],403);
    }

    public function housekeepingStatisticChart(Request $req) {
        if (have_permission('manager_mobile_access')) {
            $result = app('HousekeepingStatisticChartService')->execute($req->all());
            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'pagination' => $result['pagination']

            ],200);
        }
        return response()->json([
            'success' => false,
            'data' => []
        ],403);
    }
}
