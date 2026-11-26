<?php

namespace App\Http\Controllers\Api\Security\Patrol;

use App\Enums\WeeklyRecurrenceType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Security\Patrol\PatrolComplaint\ApproveOrRejectPatrolComplaintRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolComplaint\CreateComplaintPatrolScheduleRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolComplaint\GetComplaintPatrolScheduleDetailRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolComplaint\GetComplaintPatrolScheduleRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolComplaintArea\PendingPatrolComplaintAreaRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolComplaint\ReportPatrolComplaintRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolComplaint\RequestApprovalPatrolComplaintRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolComplaint\StartPatrolComplaintRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolComplaintArea\GetPatrolComplaintAreaDetailRequest;
use App\Http\Resources\Security\Patrol\PatrolComplaint\DetailPatrolComplaintAreaResource;
use App\Http\Resources\Security\Patrol\PatrolComplaint\ListPatrolComplaintResource;
use App\Http\Resources\Security\Patrol\PatrolScheduleArea\DetailPatrolScheduleAreaResource;
use App\Models\Security\Patrol\PatrolType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;

class PatrolComplaintController extends Controller
{
    public function getListComplaint (GetComplaintPatrolScheduleRequest $req)
    {
        $req->merge([
            'patrol_type_uuid' => PatrolType::where('name', 'Komplain')->pluck('uuid'),
            'sort_by' => 'datetime',
            'sort_type' => 'asc'
        ]);
        $service = app('GetPatrolScheduleService')->execute($req->all());
        $result = ListPatrolComplaintResource::collection($service['data']);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $result,
            'pagination' => $result['pagination'] ?? []
        ], $service['response_code']);
    }

    public function getDetailComplaint (GetComplaintPatrolScheduleDetailRequest $req)
    {
        $result = app('DetailPatrolComplaintService')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function getDetailComplaintArea (GetPatrolComplaintAreaDetailRequest $req)
    {
        $service = app('GetPatrolScheduleAreaService')->execute($req->all());
        $result = new DetailPatrolComplaintAreaResource($service['data']);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $result,
            'pagination' => $result['pagination'] ?? []
        ], $service['response_code']);
    }

    public function createComplaint (CreateComplaintPatrolScheduleRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('CreateComplaintPatrolScheduleService')->execute($req->all());
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex) {
            DB::rollBack();
            $message = $ex->getMessage();
            return response()->json([
                'success' => false,
                'message' => $message
            ],500);

        }
        
    }

        // security mulai patroli (status jadi 2:berjalan)
    public function startPatrolComplaint (StartPatrolComplaintRequest $req)
    {
        try {
            DB::beginTransaction();
            $req->merge([
                'security_uuid' => $this->security_uuid ?? Auth::user()->uuid,
            ]);

            $result = app('StartPatrolScheduleService')->execute($req->all());
            // return $result;
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex) {
            DB::rollBack();
            $message = $ex->getMessage();
            return response()->json([
                'success' => false,
                'message' => $message
            ],500);

        }
        
    }

    // security isi report, bisa disimpan, sebelum request approval (status gak berubah)
    public function reportPatrolComplaint (ReportPatrolComplaintRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('ReportPatrolScheduleService')->execute($req->all());
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex) {
            DB::rollBack();
            $message = $ex->getMessage();
            return response()->json([
                'success' => false,
                'message' => $message
            ],500);
        } 
    }

    // request approval (status jadi 3: request approval)
    public function requestApprovalPatrolComplaint (RequestApprovalPatrolComplaintRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('RequestApprovalPatrolScheduleService')->execute($req->all());
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex) {
            DB::rollBack();
            $message = $ex->getMessage();
            return response()->json([
                'success' => false,
                'message' => $message
            ],500);
        } 
    }

    // manager approve/reject patroli. approve status jadi 5: selesai, reject jadi 4: tunda
    public function approveOrRejectPatrolComplaint (ApproveOrRejectPatrolComplaintRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('ApproveOrRejectPatrolScheduleService')->execute($req->all());
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex) {
            DB::rollBack();
            $message = $ex->getMessage();
            return response()->json([
                'success' => false,
                'message' => $message
            ],500);
        } 
    }

    // tunda
    public function pendingPatrolComplaintArea (PendingPatrolComplaintAreaRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('PendingPatrolScheduleAreaService')->execute($req->all());
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex) {
            DB::rollBack();
            $message = $ex->getMessage();
            return response()->json([
                'success' => false,
                'message' => $message
            ],500);
        } 
    }
}
