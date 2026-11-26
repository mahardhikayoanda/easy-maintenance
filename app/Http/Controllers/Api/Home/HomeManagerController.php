<?php

namespace App\Http\Controllers\Api\Home;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Home\Manager\GetHomeManagerRequest;

class HomeManagerController extends Controller
{
    public function managerHome(GetHomeManagerRequest $request)
    {
        $results = app('GetHomeManagerService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }
}