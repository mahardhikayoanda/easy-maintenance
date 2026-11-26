<?php
namespace App\Http\Controllers\Api;

use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IncidentReport\ApproveIncidentReportRequest;
use App\Http\Requests\Api\IncidentReport\GetIncidentReportRequest;
use App\Http\Requests\Api\IncidentReport\StoreIncidentReportRequest;

class IncidentReportController extends Controller
{
    public function store(StoreIncidentReportRequest $req) {

        $site_asset = app('GetSiteAsset')->execute([
            'site_asset_uuid' => $req->site_asset_uuid
        ]);
        if (
            !in_array( $site_asset['data']->site->id,auth()->user()->technicianSite->pluck('id')->toArray())
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untu asset ini',
                'data' => [],
                'pagination' =>  []
            ], 403);
        }

        $req->merge([
            'technician_uuid' => auth()->user()->uuid,
            'incident_report_images' => explode(',', $req->incident_report_images),
            'datetime' => now()->format('U')
        ]);
        $result = app('StoreIncidentReport')->execute($req->all());
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function get (GetIncidentReportRequest $req,$uuid = null) {
        $req->merge([
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'incident_report_uuid' => $uuid,
        ]);
        $result = app('GetIncidentReport')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function approve (ApproveIncidentReportRequest $req, $uuid) {
        $req->merge([
            'incident_report_uuid' => $uuid,
            'manager_uuid' => auth()->user()->uuid
        ]);
        $result = app('ApproveIncidentReport')->execute($req->all());
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }
}
