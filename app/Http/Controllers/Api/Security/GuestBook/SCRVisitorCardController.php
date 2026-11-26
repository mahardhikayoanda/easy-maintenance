<?php

namespace App\Http\Controllers\Api\Security\GuestBook;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Security\GuestBook\VisitorCard\SCRCheckQrVisitorCardRequest;
use App\Http\Resources\Security\GuestBook\VisitorCard\SCRCheckQrVisitorCardResource;

class SCRVisitorCardController extends Controller
{
    public function checkQR(SCRCheckQrVisitorCardRequest $request)
    {
        $results = app('GetSCRVisitorCardService')->execute($request->all());

        $data = isset($results['data']->id) ? new SCRCheckQrVisitorCardResource($results['data']) :
            SCRCheckQrVisitorCardResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }
}