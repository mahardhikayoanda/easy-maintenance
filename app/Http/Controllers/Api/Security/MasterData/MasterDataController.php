<?php

namespace App\Http\Controllers\Api\Security\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Security\MasterData\GetAreaLocationRequest;
use App\Http\Requests\Api\Security\MasterData\GetAreaRequest;
use App\Http\Resources\Security\MasterData\Area\GetSCRAreaResource;
use App\Http\Resources\Security\MasterData\AreaLocation\GetSCRAreaLocationResource;

class MasterDataController extends Controller
{
    public function getAreaLocation (GetAreaLocationRequest $req)
    {
        $results = app('GetSCRAreaLocationService')->execute($req->all());

        $data = isset($results['data']->id) ? new GetSCRAreaLocationResource($results['data']) :
            GetSCRAreaLocationResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }

    public function getArea (GetAreaRequest $req)
    {
        $results = app('GetSCRAreaService')->execute($req->all());

        // request mobile
        if ($results['data'] == null){
            return response()->json([
                'success' => isset($results['error']) ? false : true,
                'message' => 'Area tidak ditemukan',
                'data' => null,
                'pagination' => $results['pagination'] ?? null,
            ], 200);
        }

        $data = isset($results['data']->id) ? new GetSCRAreaResource($results['data']) :
            GetSCRAreaResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }
}