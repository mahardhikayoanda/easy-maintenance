<?php

namespace App\Http\Controllers\Api\Security\Complaint;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Security\Complaint\AcceptSCRComplaintRequest;
use App\Http\Requests\Api\Security\Complaint\GetSCRComplaintDetailRequest;
use App\Http\Requests\Api\Security\Complaint\GetSCRComplaintRequest;
use App\Http\Requests\Api\Security\Complaint\RejectSCRComplaintRequest;
use App\Http\Resources\Security\Complaint\GetSCRComplaintDetailResource;
use App\Http\Resources\Security\Complaint\GetSCRComplaintResource;
use Illuminate\Support\Facades\DB;

class SCRComplaintController extends Controller
{
    public function getListComplaint(GetSCRComplaintRequest $request)
    {
        $request->merge([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);
        
        $results = app('GetSCRComplaintService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetSCRComplaintResource($results['data']) :
            GetSCRComplaintResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }

    public function getComplaintDetail(GetSCRComplaintDetailRequest $request)
    {
        $results = app('GetSCRComplaintService')->execute($request->all());

        $data = isset($results['data']->id) ? new GetSCRComplaintDetailResource($results['data']) :
            GetSCRComplaintDetailResource::collection($results['data']);

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $data,
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }

    public function acceptComplaint (AcceptSCRComplaintRequest $request) 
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
                        'area_security' => [[
                            'area_uuid' => $complaint['area']['uuid'],
                            'securities' => $request->securities,
                            'problem_note' => $request->problem_note,
                            'other_information' => $request->other_information,
                            'photo' => $request->complaint_images
                        ]]
                    ]]
                ]
            ]);

            $result = app('CreateComplaintPatrolScheduleService')->execute($request['complaint_dto'],true);
            
            $complaint = app('UpdateSCRComplaintService')->execute([
                'patrol_schedule_uuid' => $result['data']['uuid'],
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

    public function rejectComplaint (RejectSCRComplaintRequest $request) 
    {
        try {
            DB::beginTransaction();
            $complaint = app('UpdateSCRComplaintService')->execute([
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