<?php

namespace App\Http\Controllers\Api\Security\Patrol;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Security\Patrol\GetAvailableSecurityRequest;
use App\Http\Requests\Api\Security\Patrol\GetPatrolSecurityRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatrolSecurityController extends Controller
{
    public function getAvailableSecurity(GetAvailableSecurityRequest $req)
    {
        $result = app('GetAvailableSecurityService')->execute([
            'site_id_in' => $req->site_id_in ?? Auth::user()->arrayOfSiteAccess(),
            'absent_datetime' => $req->absent_datetime ?? null,
            'area_location_uuid' => $req->area_location_uuid ?? null
        ]);

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Available Security retrieved successfully',
            'data' => $result['data'],
            'pagination' => null,
        ], 200);
    }

    public function getSecurity(GetPatrolSecurityRequest $req)
    {
        $req->merge([
            'site_id_in' => $req->site_id_in ?? Auth::user()->arrayOfSiteAccess(),
        ]);

        $result = app('GetSecurityService')->execute($req->all());

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Security retrieved successfully',
            'data' => $result['data'],
            'pagination' => null,
        ], 200);
    }

}
