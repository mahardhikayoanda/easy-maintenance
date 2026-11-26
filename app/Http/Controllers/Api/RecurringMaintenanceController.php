<?php
namespace App\Http\Controllers\Api;

use App\Enums\WeeklyRecurrenceType;
use App\Helpers\DateTime;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\MaintenanceSchedule\CreateRecurringMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceSchedule\GetRecurringMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceTitle\GetMaintenanceTitleRequest;
use App\Http\Resources\GetMaintenanceScheduleResource;
use App\Http\Resources\GetMaintenanceTitleResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecurringMaintenanceController extends Controller
{
    public function createRecurringMaintenanceSchedule (CreateRecurringMaintenanceScheduleRequest $req) 
    {
        try {
            DB::beginTransaction();
            $req->merge([
                'manager_uuid' => auth()->user()->uuid,
                'technicians' => explode(',',$req->technicians)
            ]);
            $result = app('CreateRecurringMaintenanceSchedule')->execute($req->all());
            // return $result;
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex){
            DB::rollback();
            $message = $ex->getMessage();
            return response()->json([
                'success' => false,
                'message' => $message
            ],500);
        }
    }

    public function getTitle(GetMaintenanceTitleRequest $req)
    {
        $result = app('GetMaintenanceTitle')->execute($req->all());
        $data = (!isset($result['data']->id)) ?
        GetMaintenanceTitleResource::collection($result['data']) :
        new GetMaintenanceTitleResource($result['data']);

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Maintenance Title retrieved successfully',
            'data' => $data,
            'pagination' => null,
        ], 200);
    }

    public function getSchedule(GetRecurringMaintenanceScheduleRequest $req)
    {
        $result = app('GetMaintenanceSchedule')->execute($req->all());
        $data = (!isset($result['data']->id)) ?
        GetMaintenanceScheduleResource::collection($result['data']) :
        new GetMaintenanceScheduleResource($result['data']);

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Maintenance Schedule retrieved successfully',
            'data' => $data,
            'pagination' => null,
        ], 200);
    }

    public function getType(Request $req)
    {
        $result = app('GetMaintenanceRecurrenceType')->execute($req->all());

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Maintenance Recurrence Type retrieved successfully',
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
}
