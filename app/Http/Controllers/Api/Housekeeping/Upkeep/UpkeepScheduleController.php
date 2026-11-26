<?php

namespace App\Http\Controllers\Api\Housekeeping\Upkeep;

use App\Enums\WeeklyRecurrenceType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Housekeeping\Upkeep\GetUpkeepCounterRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\GetUpkeepStatusCounterRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepSchedule\ApproveOrRejectUpkeepScheduleRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepSchedule\CreateRecurringUpkeepScheduleRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepSchedule\EditUpkeepScheduleRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepSchedule\GetUpkeepScheduleDetailRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepSchedule\RequestApprovalUpkeepScheduleRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepSchedule\StartUpkeepScheduleRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepScheduleArea\GetUpkeepScheduleAreaDetailRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepScheduleArea\PendingUpkeepScheduleAreaRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepSchedule\ReportUpkeepScheduleRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepSchedule\GetRecurringUpkeepScheduleRequest;
use App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepScheduleArea\DownloadPDFUpkeepScheduleAreaRequest;
use App\Http\Resources\Housekeeping\Upkeep\UpkeepSchedule\ListUpkeepScheduleResource;
use App\Http\Resources\Housekeeping\Upkeep\UpkeepScheduleArea\DetailUpkeepScheduleAreaResource;
use App\Models\Housekeeping\Upkeep\UpkeepType;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UpkeepScheduleController extends Controller
{
    public function getListSchedule (GetRecurringUpkeepScheduleRequest $req)
    {
        $req->merge([
            'upkeep_type_uuid' => UpkeepType::where('name', 'Terjadwal')->pluck('uuid'),
            'sort_by' => 'datetime',
            'sort_type' => 'asc',
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);
        $service = app('GetUpkeepScheduleService')->execute($req->all());
        $result = ListUpkeepScheduleResource::collection($service['data']);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $result,
            'pagination' => $result['pagination'] ?? []
        ], $service['response_code']);
    }

    public function getDetailSchedule (GetUpkeepScheduleDetailRequest $req)
    {
        $result = app('DetailUpkeepScheduleService')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function getDetailScheduleArea (GetUpkeepScheduleAreaDetailRequest $req)
    {
        $service = app('GetUpkeepScheduleAreaService')->execute($req->all());
        $result = new DetailUpkeepScheduleAreaResource($service['data']);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $result,
            'pagination' => $result['pagination'] ?? []
        ], $service['response_code']);
    }

    public function getUpkeepCounter (GetUpkeepCounterRequest $req)
    {
        $req->merge([
            'site_id_in' => auth()->user()->arrayOfSiteAccess()
        ]);

        $service = app('GetUpkeepCounterService')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $service['data'],
            'pagination' => $service['pagination'] ?? []
        ], $service['response_code']);
    }

    public function getUpkeepStatusCounter (GetUpkeepStatusCounterRequest $req)
    {
        $service = app('GetUpkeepStatusCounterService')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $service['message'],
            'data' => $service['data'],
            'pagination' => $service['pagination'] ?? []
        ], $service['response_code']);
    }

    public function getType(Request $req)
    {
        $result = app('GetUpkeepRecurrenceTypeService')->execute($req->all());

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Upkeep Recurrence Type retrieved successfully',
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

    public function createRecurring (CreateRecurringUpkeepScheduleRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('CreateRecurringUpkeepScheduleService')->execute($req->all());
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
    public function startUpkeepSchedule (StartUpkeepScheduleRequest $req)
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
    public function reportUpkeepSchedule (ReportUpkeepScheduleRequest $req)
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
    public function requestApprovalUpkeepSchedule (RequestApprovalUpkeepScheduleRequest $req)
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
    public function approveOrRejectUpkeepSchedule (ApproveOrRejectUpkeepScheduleRequest $req)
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
    public function pendingUpkeepScheduleArea (PendingUpkeepScheduleAreaRequest $req)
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

    // edit
    public function editUpkeepSchedule (EditUpkeepScheduleRequest $req)
    {
        try {
            DB::beginTransaction();
            $result = app('EditUpkeepScheduleService')->execute($req->all());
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

    public function downloadPDF(DownloadPDFUpkeepScheduleAreaRequest $request) 
    {
        $request->merge([
            'upkeep_schedule_uuid' => $request->upkeep_schedule_uuid,
            'upkeep_schedule_area_uuid' => $request->upkeep_schedule_area_uuid,
        ]);

        $data = app('GetUpkeepScheduleAreaService')->execute($request->all());

        $qr_image = app('GenerateQrInternalAreaImage')->execute([
            'area_uuid' => $data['data']->area->uuid,
            'type' => 'housekeeping'
        ]);

        $area_name = $data['data']->area->name;
        $pdf = PDF::loadView('pdf.housekeeping.housekeeping_upkeep_area_report', [
            'data' => $data['data'],
            'qr_image' => $qr_image['data']
        ]);

        return $pdf->download("upkeep-$area_name-report.pdf"); 
    }


}
