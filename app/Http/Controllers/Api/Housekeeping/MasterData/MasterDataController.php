<?php

namespace App\Http\Controllers\Api\Housekeeping\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Housekeeping\MasterData\GetAreaLocationRequest;
use App\Http\Requests\Api\Housekeeping\MasterData\GetAreaRequest;
use App\Http\Resources\Housekeeping\MasterData\Area\GetHSKAreaResource;
use App\Http\Resources\Housekeeping\MasterData\AreaLocation\GetHSKAreaLocationResource;

class MasterDataController extends Controller
{
    public function getAreaLocation (GetAreaLocationRequest $req)
    {
        $results = app('GetHSKAreaLocationService')->execute($req->all());

        $data = isset($results['data']->id) ? new GetHSKAreaLocationResource($results['data']) :
            GetHSKAreaLocationResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }

    public function getArea (GetAreaRequest $req)
    {
        $results = app('GetHSKAreaService')->execute($req->all());

        // request mobile
        if ($results['data'] == null){
            return response()->json([
                'success' => isset($results['error']) ? false : true,
                'message' => 'Area tidak ditemukan',
                'data' => null,
                'pagination' => $results['pagination'] ?? null,
            ], 200);
        }

        $data = isset($results['data']->id) ? new GetHSKAreaResource($results['data']) :
            GetHSKAreaResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }
}