<?php

namespace App\Http\Controllers\Api\Housekeeping\Upkeep;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Housekeeping\Upkeep\GetUpkeepHousekeepingRequest;
use App\Http\Resources\Housekeeping\GetAvailableHousekeepingResource;
use Illuminate\Support\Facades\Auth;

class UpkeepHousekeepingController extends Controller
{
    public function getHousekeeping(GetUpkeepHousekeepingRequest $req)
    {
        $req->merge([
            'site_id_in' => $req->site_id_in ?? Auth::user()->arrayOfSiteAccess(),
        ]);

        $result = app('GetHousekeepingService')->execute($req->all());

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Housekeeping retrieved successfully',
            'data' => $result['data'],
            'pagination' => null,
        ], 200);
    }

    public function getAvailableHousekeeping(GetUpkeepHousekeepingRequest $req)
    {
        $req->merge([
            'site_id_in' => $req->site_id_in ?? Auth::user()->arrayOfSiteAccess(),
            'absent_datetime' => $req->absent_datetime ?? null,
            'area_location_uuid' => $req->area_location_uuid ?? null
        ]);

        $result = app('GetHousekeepingService')->execute($req->all());

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Housekeeping retrieved successfully',
            'data' => $result['data'],
            'pagination' => null,
        ], 200);
    }

}
