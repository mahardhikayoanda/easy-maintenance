<?php
namespace App\Http\Controllers\Api\Housekeeping\Incident;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Housekeeping\Incident\ApproveHSKIncidentReportRequest;
use App\Http\Requests\Api\Housekeeping\Incident\CreateHSKIncidentReportRequest;
use App\Http\Requests\Api\Housekeeping\Incident\GetHSKIncidentReportDetailRequest;
use App\Http\Requests\Api\Housekeeping\Incident\GetHSKIncidentReportRequest;
use App\Http\Resources\Housekeeping\Incident\GetHSKIncidentDetailResource;
use App\Http\Resources\Housekeeping\Incident\GetHSKIncidentResource;

class HSKIncidentReportController extends Controller
{
    public function getIncidentReport (GetHSKIncidentReportRequest $request) {
        $results = app('GetHSKIncidentReportService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetHSKIncidentResource($results['data']) :
            GetHSKIncidentResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }

    public function getIncidentReportDetail (GetHSKIncidentReportDetailRequest $request) {

        $results = app('GetHSKIncidentReportService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetHSKIncidentDetailResource($results['data']) :
            GetHSKIncidentDetailResource::collection($results['data']);

        return response()->json([
            'success' => ( isset($results['error']) ? false : true ),
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? []
        ], $results['response_code']);
    }

    public function createIncidentReport(CreateHSKIncidentReportRequest $request)
    {
        $results = app('StoreHSKIncidentReportService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }

    public function approveIncidentReport(ApproveHSKIncidentReportRequest $request)
    {
        $results = app('ApproveHSKIncidentReportService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
        ], $results['response_code']);
    }
}
