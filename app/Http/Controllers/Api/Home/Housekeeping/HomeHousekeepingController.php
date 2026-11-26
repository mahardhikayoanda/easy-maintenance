<?php

namespace App\Http\Controllers\Api\Home\Housekeeping;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Home\Housekeeping\GetHomeHousekeepingRequest;
use Illuminate\Support\Facades\Auth;

class HomeHousekeepingController extends Controller
{
    public function housekeepingHome(GetHomeHousekeepingRequest $request)
    {
        $request->merge([
            'assigned_housekeeping_uuid' => $dto['assigned_housekeeping_uuid'] ?? Auth::user()->uuid,
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        return $results = app('GetHomeHousekeepingService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }
}