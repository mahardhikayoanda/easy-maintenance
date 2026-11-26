<?php
namespace App\Http\Controllers\Api\Security\Incident;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Security\Incident\ApproveSCRIncidentReportRequest;
use App\Http\Requests\Api\Security\Incident\CreateSCRIncidentReportRequest;
use App\Http\Requests\Api\Security\Incident\DetailSCRIncidentReportRequest;
use App\Http\Requests\Api\Security\Incident\GetSCRIncidentReportDetailRequest;
use App\Http\Requests\Api\Security\Incident\GetSCRIncidentReportRequest;
use App\Http\Resources\Security\Incident\GetSCRIncidentDetailResource;
use App\Http\Resources\Security\Incident\GetSCRIncidentResource;

class SCRIncidentReportController extends Controller
{
    public function getIncidentReport (GetSCRIncidentReportRequest $request) {
        $results = app('GetSCRIncidentReportService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetSCRIncidentResource($results['data']) :
            GetSCRIncidentResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }

    public function getIncidentReportDetail (GetSCRIncidentReportDetailRequest $request) {

        $results = app('GetSCRIncidentReportService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetSCRIncidentDetailResource($results['data']) :
            GetSCRIncidentDetailResource::collection($results['data']);

        return response()->json([
            'success' => ( isset($results['error']) ? false : true ),
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? []
        ], $results['response_code']);
    }

    public function createIncidentReport(CreateSCRIncidentReportRequest $request)
    {
        $results = app('StoreSCRIncidentReportService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function approveIncidentReport(ApproveSCRIncidentReportRequest $request)
    {
        $results = app('ApproveSCRIncidentReportService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }
}
