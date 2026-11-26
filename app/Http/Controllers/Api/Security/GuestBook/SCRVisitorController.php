<?php

namespace App\Http\Controllers\Api\Security\GuestBook;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Security\GuestBook\Visitor\GetSCRVisitorDetailRequest;
use App\Http\Requests\Api\Security\GuestBook\Visitor\SCRCheckInVisitorRequest;
use App\Http\Requests\Api\Security\GuestBook\Visitor\SCRCheckOutVisitorRequest;
use App\Http\Requests\Api\Security\GuestBook\Visitor\GetSCRVisitorRequest;
use App\Http\Resources\Security\GuestBook\Visitor\GetSCRVisitorDetailResource;
use App\Http\Resources\Security\GuestBook\Visitor\GetSCRVisitorResource;

class SCRVisitorController extends Controller
{
    public function getListVisitor(GetSCRVisitorRequest $request)
    {
        $request->merge([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        $results = app('GetSCRVisitorService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetSCRVisitorResource($results['data']) :
            GetSCRVisitorResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }

    public function getListVisitorDetail(GetSCRVisitorDetailRequest $request)
    {
        $results = app('GetSCRVisitorService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetSCRVisitorDetailResource($results['data']) :
            GetSCRVisitorDetailResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }

    public function checkIn(SCRCheckInVisitorRequest $request)
    {
        $results = app('StoreSCRVisitorService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function checkOut(SCRCheckOutVisitorRequest $request)
    {
        $results = app('UpdateSCRVisitorService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }
}