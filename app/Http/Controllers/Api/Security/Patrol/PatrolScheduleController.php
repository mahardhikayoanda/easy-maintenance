<?php

namespace App\Http\Controllers\Api\Security\Patrol;

use App\Enums\WeeklyRecurrenceType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Security\Patrol\GetPatrolCounterRequest;
use App\Http\Requests\Api\Security\Patrol\GetPatrolStatusCounterRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolSchedule\CreateRecurringPatrolScheduleRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolSchedule\GetPatrolScheduleDetailRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolSchedule\GetRecurringPatrolScheduleRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolSchedule\ApproveOrRejectPatrolScheduleRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolSchedule\EditPatrolScheduleRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolSchedule\ReportPatrolScheduleRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolSchedule\RequestApprovalPatrolScheduleRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolSchedule\StartPatrolScheduleRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolScheduleArea\DownloadPDFPatrolScheduleAreaRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolScheduleArea\GetPatrolScheduleAreaDetailRequest;
use App\Http\Requests\Api\Security\Patrol\PatrolScheduleArea\PendingPatrolScheduleAreaRequest;
use App\Http\Resources\Security\Patrol\PatrolSchedule\ListPatrolScheduleResource;
use App\Http\Resources\Security\Patrol\PatrolScheduleArea\DetailPatrolScheduleAreaResource;
use App\Models\Security\Patrol\PatrolType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class PatrolScheduleController extends Controller
{
    public function getListSchedule (GetRecurringPatrolScheduleRequest $req)
    {
        $req->merge([
            'patrol_type_uuid' => PatrolType::where('name', 'Terjadwal')->pluck('uuid'),
            'sort_by' => 'datetime',
            'sort_type' => 'asc',
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);
        $service = app('GetPatrolScheduleService')->execute($req->all());
        $result = ListPatrolScheduleResource::collection($service['data']);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $result,
            'pagination' => $result['pagination'] ?? []
        ], $service['response_code']);
    }

    public function getDetailSchedule (GetPatrolScheduleDetailRequest $req)
    {
        $result = app('DetailPatrolScheduleService')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function getDetailScheduleArea (GetPatrolScheduleAreaDetailRequest $req)
    {
        $service = app('GetPatrolScheduleAreaService')->execute($req->all());
        $result = new DetailPatrolScheduleAreaResource($service['data']);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $result,
            'pagination' => $result['pagination'] ?? []
        ], $service['response_code']);
    }

    public function getPatrolCounter (GetPatrolCounterRequest $req)
    {
        $req->merge([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        $service = app('GetPatrolCounterService')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $service['data'],
            'pagination' => $service['pagination'] ?? []
        ], $service['response_code']);
    }

    public function getPatrolStatusCounter (GetPatrolStatusCounterRequest $req)
    {
        $service = app('GetPatrolStatusCounterService')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $service['data'],
            'pagination' => $service['pagination'] ?? []
        ], $service['response_code']);
    }

    public function getType(Request $req)
    {
        $result = app('GetPatrolRecurrenceTypeService')->execute($req->all());

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Patrol Recurrence Type retrieved successfully',
            'data' => $result['data'],
            'pagination' => null,
        ], 200);
    }

    public function getWeeklyRecurrenceType(Request $req)
    {
        $result = WeeklyRecurrenceType::options();

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Weekly Recurrence Type retrieved successfully',
            'data' => $result,
            'pagination' => null,
        ], 200);
    }

    public function getAvailableSecurity(Request $req)
    {
        $result = app('GetAvailableSecurity')->execute([
            'site_uuid' => Auth::user()->arrayOfSiteAccess()
        ]);

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Available Security retrieved successfully',
            'data' => $result['data'],
            'pagination' => null,
        ], 200);
    }

    public function createRecurring (CreateRecurringPatrolScheduleRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('CreateRecurringPatrolScheduleService')->execute($req->all());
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
    public function startPatrolSchedule (StartPatrolScheduleRequest $req)
    {
        try {
            DB::beginTransaction();
            $req->merge([
                'security_uuid' => $this->security_uuid ?? Auth::user()->uuid,
            ]);

            $result = app('StartPatrolScheduleService')->execute($req->all());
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
    public function reportPatrolSchedule (ReportPatrolScheduleRequest $req)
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
    public function requestApprovalPatrolSchedule (RequestApprovalPatrolScheduleRequest $req)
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
    public function approveOrRejectPatrolSchedule (ApproveOrRejectPatrolScheduleRequest $req)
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
    public function pendingPatrolScheduleArea (PendingPatrolScheduleAreaRequest $req)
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

    // edit
    public function editPatrolSchedule (EditPatrolScheduleRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('EditPatrolScheduleService')->execute($req->all());
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['paginations'] ?? []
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

    public function downloadPDF(DownloadPDFPatrolScheduleAreaRequest $request) 
    {
        $request->merge([
            'patrol_schedule_uuid' => $request->patrol_schedule_uuid,
            'patrol_schedule_area_uuid' => $request->patrol_schedule_area_uuid,
        ]);

        $data = app('GetPatrolScheduleAreaService')->execute($request->all());

        $qr_image = app('GenerateQrInternalAreaImage')->execute([
            'area_uuid' => $data['data']->area->uuid,
            'type' => 'security'
        ]);

        $area_name = $data['data']->area->name;
        $pdf = PDF::loadView('pdf.security.security_patrol_area_report', [
            'data' => $data['data'],
            'qr_image' => $qr_image['data']
        ]);

        return $pdf->download("patrol-$area_name-report.pdf"); 
    }


}
