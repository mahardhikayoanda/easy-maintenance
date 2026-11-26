<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Complaint\AcceptComplaintRequest;
use App\Http\Requests\Api\Complaint\GetComplaintRequest;
use App\Http\Requests\Api\Complaint\RejectComplaintRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{
    public function get (GetComplaintRequest $req) {
        $req->merge([
            "manager_uuid" => auth()->user()->uuid,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            "status" => 2
        ]);
        $result = app('GetComplaint')->execute($req->all());
        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function accept (AcceptComplaintRequest $req, $complaint_uuid) {
        $complaint =  app('GetComplaint')->execute([
            'complaint_uuid' => $complaint_uuid,
            "manager_uuid" => auth()->user()->uuid,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        if ($complaint['data'] == null)
        return response()->json([
            'success' => false,
            'message' => 'not found',
        ], 404);

        if ($complaint['data']->status!=2)
        return response()->json([
            'success' => false,
            'message' => 'Complaint status not waiting',
        ], 400);

        try {
            DB::beginTransaction();
            $complaint = $complaint['data'];

            $result = app('CreateComplaintMaintenanceSchedule')->execute([
                'problem_note' => $req->problem_note,
                'other_information' => $req->other_information,
                'photo' => implode(',',$complaint->image->pluck('uuid')->toArray()),
                'site_uuid' => $complaint->area->site->uuid,
                'manager_uuid' => auth()->user()->uuid,
                'maintenance_type_id' => 2,
                'site_asset_uuid' => $complaint->siteAsset->uuid,
                'technicians' => explode(',',$req->technicians),
                'datetime' => (int) $req->datetime
            ],true);

            $maintenance_schedule_uuid = $result['data']->maintenanceAsset->maintenanceSchedule->uuid;
            $complaint = app('UpdateComplaint')->execute([
                'complaint_uuid' => $complaint_uuid,
                'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
                "manager_id" => auth()->user()->id,
                'accepted_at' => now()->format('U'),
                'status' => 3
            ],true);
            DB::commit();
            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $complaint['message'],
                'data' => $complaint['data'],
                'pagination' => $result['pagination'] ?? []
            ], $complaint['response_code'] > 500 && $complaint['response_code'] < 1 ? 500 : $complaint['response_code']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [],
                'pagination' => []
            ], 500);
        }
    }

    public function reject (RejectComplaintRequest $req, $complaint_uuid) {
        $complaint =  app('GetComplaint')->execute([
            'complaint_uuid' => $complaint_uuid,
            "manager_uuid" => auth()->user()->uuid,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
        ]);

        if ($complaint['data'] == null)
        return response()->json([
            'success' => false,
            'message' => 'not found',
        ], 404);

        $complaint = app('UpdateComplaint')->execute([
            'complaint_uuid' => $complaint_uuid,
            "manager_id" => auth()->user()->id,
            'rejected_at' => now()->format('U'),
            "reject_reason" => $req->reject_reason,
            'status' => 4
        ]);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $complaint['message'],
            'data' => $complaint['data'],
            'pagination' => $result['pagination'] ?? []
        ], $complaint['response_code']);


    }
}
