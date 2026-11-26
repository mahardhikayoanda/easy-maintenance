<?php
namespace App\Http\Controllers;

use App\Enums\WeeklyRecurrenceType;
use App\Helpers\DateTime;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\MaintenanceSchedule\CreateRecurringMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceSchedule\GetMaintenanceScheduleRequest;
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

    public function getSchedule(GetMaintenanceScheduleRequest $req)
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
        $dish_types = WeeklyRecurrenceType::options();

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Dish types retrieved successfully',
            'data' => $dish_types,
            'pagination' => null,
        ], 200);
    }

    public function grid(Request $req)
    {
        if (!have_permission('reminder_view')) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to access this resource'
            ], 403);
        }

        $req->merge([
            'per_page' => $req->length,
                'page' => $req->start/$req->length + 1,
                'with_pagination' => true,
                'search_param' => $req->search['value'],
                'sort_by' => 'created_at',
                'sort_type' => 'desc',
                'site_id_in' => auth()->user()->arrayOfSiteAccess(),
                'null_datetime' => true,
                'maintenance_date_range' => DateTime::dayMonthYearFilterEpochAdjustment([
                    'filter_type' => $req->filter_type,
                    'day_filter' => $req->maintenance_date_range,
                    'month_filter' => $req->month,
                    'year_filter' => $req->year,
                ])
        ]);

        $result = app('GetMaintenanceSchedule')->execute($req->all());

        return response()->json([
            'success' => isset($result['error']) ? false : true,
            'message' => 'Recurring Maintenance retrieved successfully',
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], 200);
    }
}
