<?php

namespace App\Http\Controllers\Api\Home\Security;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Home\Security\GetHomeSecurityRequest;
use Illuminate\Support\Facades\Auth;

class HomeSecurityController extends Controller
{
    public function securityHome(GetHomeSecurityRequest $request)
    {
        $request->merge([
            'assigned_security_uuid' => $dto['assigned_security_uuid'] ?? Auth::user()->uuid,
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        return $results = app('GetHomeSecurityService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }
}