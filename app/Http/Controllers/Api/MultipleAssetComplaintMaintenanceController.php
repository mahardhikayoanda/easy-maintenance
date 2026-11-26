<?php
namespace App\Http\Controllers\Api;

use App\Enums\WeeklyRecurrenceType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MultipleAssetComplaintMaintenanceController extends Controller
{
    public function createComplaint (Request $req) 
    {
        try {
            DB::beginTransaction();
            $req->merge([
                'problem_note' => $req->problem_note,
                'other_information' => $req->other_information,
                'photo' => isset($req->image_uuid) ? implode(',',$req->image_uuid) : null,
                'site_uuid' => $req->site_uuid,
                'manager_uuid' => $req->manager_uuid ?? auth()->user()->uuid,
                'maintenance_type_id' => 2,
                // 'site_asset_uuid' => $req->site_assets[0] ?? null,
                'site_assets' => $req->site_assets,
                'technicians' => $req->technicians,
                'datetime' => (int) $req->datetime
            ]);
            $result = app('CreateMultipleAssetComplaintMaintenanceSchedule')->execute($req->all());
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

    public function editComplaint (Request $req) 
    {
        try {
            DB::beginTransaction();
            $req->merge([
                'problem_note' => $req->problem_note,
                'other_information' => $req->other_information,
                'photo' => isset($req->image_uuid) ? implode(',',$req->image_uuid) : null,
                'site_uuid' => $req->site_uuid,
                'manager_uuid' => $req->manager_uuid ?? auth()->user()->uuid,
                'maintenance_type_id' => 2,
                // 'site_asset_uuid' => $req->site_assets[0] ?? null,
                'site_assets' => $req->site_assets,
                'technicians' => $req->technicians,
                'datetime' => (int) $req->datetime
            ]);
            $result = app('EditMultipleAssetComplaintMaintenanceSchedule')->execute($req->all());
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
}
