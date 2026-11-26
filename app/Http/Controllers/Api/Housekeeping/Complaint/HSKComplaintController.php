<?php

namespace App\Http\Controllers\Api\Housekeeping\Complaint;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Housekeeping\Complaint\AcceptHSKComplaintRequest;
use App\Http\Requests\Api\Housekeeping\Complaint\GetHSKComplaintDetailRequest;
use App\Http\Requests\Api\Housekeeping\Complaint\GetHSKComplaintRequest;
use App\Http\Requests\Api\Housekeeping\Complaint\RejectHSKComplaintRequest;
use App\Http\Resources\Housekeeping\Complaint\GetHSKComplaintDetailResource;
use App\Http\Resources\Housekeeping\Complaint\GetHSKComplaintResource;
use Illuminate\Support\Facades\DB;

class HSKComplaintController extends Controller
{
    public function getListComplaint(GetHSKComplaintRequest $request)
    {
        $results = app('GetHSKComplaintService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetHSKComplaintResource($results['data']) :
            GetHSKComplaintResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }

    public function getComplaintDetail(GetHSKComplaintDetailRequest $request)
    {
        $results = app('GetHSKComplaintService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetHSKComplaintDetailResource($results['data']) :
            GetHSKComplaintDetailResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }

    public function acceptComplaint (AcceptHSKComplaintRequest $request) 
    {
        try {
            DB::beginTransaction();
            $complaint = collect($request->complaint);

            $request->merge([
                'complaint_dto' => [
                    'site_uuid' => $complaint['area_location']['site']['uuid'],
                    'manager_uuid' => $request->manager_uuid,
                    'datetime' => $request->datetime,
                    'area_locations' => [[
                        'uuid' => $complaint['area_location']['uuid'],
                        'area_housekeeping' => [[
                            'area_uuid' => $complaint['area']['uuid'],
                            'housekeepings' => $request->housekeepings,
                            'problem_note' => $request->problem_note,
                            'other_information' => $request->other_information,
                            'photo' => $request->complaint_images
                        ]]
                    ]]
                ]
            ]);

            $result = app('CreateComplaintUpkeepScheduleService')->execute($request['complaint_dto'],true);
            
            $complaint = app('UpdateHSKComplaintService')->execute([
                'upkeep_schedule_uuid' => $result['data']['uuid'],
                'complaint_uuid' => $complaint['uuid'],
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

    public function rejectComplaint (RejectHSKComplaintRequest $request) 
    {
        try {
            DB::beginTransaction();
            $complaint = app('UpdateHSKComplaintService')->execute([
                'complaint_uuid' => $request->complaint_uuid,
                "manager_id" => auth()->user()->id,
                'rejected_at' => now()->format('U'),
                "reject_reason" => $request->reject_reason,
                'status' => 4
            ]);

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
}
