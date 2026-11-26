<?php

namespace App\Http\Controllers\Api\Housekeeping\Upkeep;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaint\ApproveOrRejectUpkeepComplaintRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaint\CreateComplaintUpkeepScheduleRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaint\EditUpkeepScheduleComplaintRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaint\GetComplaintUpkeepScheduleDetailRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaint\GetComplaintUpkeepScheduleRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaint\ReportUpkeepComplaintRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaint\RequestApprovalUpkeepComplaintRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaint\StartUpkeepComplaintRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaintArea\GetUpkeepComplaintAreaDetailRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaintArea\PendingUpkeepComplaintAreaRequest;
use App\Http\Resources\Housekeeping\Upkeep\UpkeepComplaint\DetailUpkeepComplaintAreaResource;
use App\Http\Resources\Housekeeping\Upkeep\UpkeepComplaint\ListUpkeepComplaintResource;
use App\Models\Housekeeping\Upkeep\UpkeepType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UpkeepComplaintController extends Controller
{
    public function getListComplaint (GetComplaintUpkeepScheduleRequest $req)
    {
        $req->merge([
            'upkeep_type_uuid' => UpkeepType::where('name', 'Komplain')->pluck('uuid'),
            'sort_by' => 'datetime',
            'sort_type' => 'asc',
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);
        $service = app('GetUpkeepScheduleService')->execute($req->all());
        $result = ListUpkeepComplaintResource::collection($service['data']);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $result,
            'pagination' => $result['pagination'] ?? []
        ], $service['response_code']);
    }

    public function getDetailComplaint (GetComplaintUpkeepScheduleDetailRequest $req)
    {
        $result = app('DetailUpkeepComplaintService')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function getDetailComplaintArea (GetUpkeepComplaintAreaDetailRequest $req)
    {
        $service = app('GetUpkeepScheduleAreaService')->execute($req->all());
        $result = new DetailUpkeepComplaintAreaResource($service['data']);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $result,
            'pagination' => $result['pagination'] ?? []
        ], $service['response_code']);
    }

    public function createComplaint (CreateComplaintUpkeepScheduleRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('CreateComplaintUpkeepScheduleService')->execute($req->all());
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


    // housekeeping mulai upkeepi (status jadi 2:berjalan)
    public function startUpkeepComplaint (StartUpkeepComplaintRequest $req)
    {
        try {
            DB::beginTransaction();
            $req->merge([
                'housekeeping_uuid' => $this->housekeeping_uuid ?? Auth::user()->uuid,
            ]);
            $result = app('StartUpkeepScheduleService')->execute($req->all());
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

    // housekeeping isi report, bisa disimpan, sebelum request approval (status gak berubah)
    public function reportUpkeepComplaint (ReportUpkeepComplaintRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('ReportUpkeepScheduleService')->execute($req->all());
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
    public function requestApprovalUpkeepComplaint (RequestApprovalUpkeepComplaintRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('RequestApprovalUpkeepScheduleService')->execute($req->all());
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

    // manager approve/reject upkeepi. approve status jadi 5: selesai, reject jadi 4: tunda
    public function approveOrRejectUpkeepComplaint (ApproveOrRejectUpkeepComplaintRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('ApproveOrRejectUpkeepScheduleService')->execute($req->all());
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
    public function pendingUpkeepComplaintArea (PendingUpkeepComplaintAreaRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('PendingUpkeepScheduleAreaService')->execute($req->all());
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

    public function editPatrolComplaint (EditUpkeepScheduleComplaintRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('EditUpkeepScheduleComplaintService')->execute($req->all());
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
