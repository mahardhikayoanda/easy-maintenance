<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\MaintenanceAsset\ApproveOrRejectMaintenanceAssetRequest;
use App\Http\Requests\Api\MaintenanceAsset\FinishMaintenanceAssetRequest;
use App\Http\Requests\Api\MaintenanceAsset\StartMaintenanceAssetRequest;
use App\Http\Requests\Api\MaintenanceAsset\GetMaintenanceAssetRequest;
use App\Http\Requests\Api\MaintenanceAsset\HistoryMaintenanceAssetRequest;
use App\Http\Requests\Api\MaintenanceAsset\PendingMaintenanceAssetRequest;
use App\Http\Requests\Api\MaintenanceAsset\RequestApprovalMaintenanceAssetRequest;
use App\Http\Requests\Api\MaintenanceAsset\SetIsGantiSparepartMaintenanceAssetRequest;
use App\Http\Resources\GetMaintenanceAssetResource;
use Illuminate\Support\Facades\DB;

class MaintenanceAssetController extends Controller
{

    public function get(GetMaintenanceAssetRequest $req, $uuid = null) {
        $dto = [
            'maintenance_asset_uuid' => $uuid,
            'maintenance_schedule_uuid' => $req->maintenance_schedule_uuid,
            'search_param' => $req->search_param,
            'per_page' => $req->per_page,
            'page' => $req->page,
            'with_pagination' => true,
            'date_filter' => $req->date_filter,
            'month_filter' => $req->month_filter,
            'year_filter' => $req->year_filter,
            'site_asset_uuid' => $req->site_asset_uuid,
        ];
        if (auth()->user()->userRole->role_id == 3) {
            $dto['site_id_in'] = auth()->user()->arrayOfSiteAccess();
        }

        if (auth()->user()->userRole->role_id == 2) {
            $dto['technician_id'] = auth()->user()->id;
        }

        $result = app('GetMaintenanceAsset')->execute($dto);

        isset($result['data']->id) ?
        $data = new GetMaintenanceAssetResource($result['data']) :
        $data = GetMaintenanceAssetResource::collection($result['data']);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $data,
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function startMaintenanceAsset(StartMaintenanceAssetRequest $req)
    {
        $dto = [
            'maintenance_asset_uuid' => $req->maintenance_asset_uuid,
            'technician_id' => auth()->user()->id,
            'is_start' => $req->is_start ? true : false,
            'technicians' => $req->technicians
        ];

        $result = app('StartMaintenanceAsset')->execute($dto);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function pendingMaintenanceAsset (PendingMaintenanceAssetRequest $req) {
        $dto = [
            'maintenance_asset_uuid' => $req->maintenance_asset_uuid,
            'remark' => $req->remark,
            'pending_remark' => $req->pending_remark,
            'status_id' => 4,
            'reports' => $req->reports,
        ];
        $result = app('UpdateMaintenanceAssetReport')->execute($dto);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }



    public function requestApprovalMaintenanceAsset (RequestApprovalMaintenanceAssetRequest $req) {
        try {
            $dto = [
                'maintenance_asset_uuid' => $req->maintenance_asset_uuid,
                'remark' => $req->remark,
                'pending_remark' => $req->pending_remark,
                'status_id' => 3,
                'reports' => $req->reports,
                'technician_id' => auth()->user()->id,
                'technicians' => $req->technicians
            ];
            DB::beginTransaction();
            $result = app('UpdateMaintenanceAssetReport')->execute($dto);
            // return $result;

            $dto = [
                'maintenance_asset_uuid' => $req->maintenance_asset_uuid,
                'is_ganti_sparepart' => $req->is_ganti_sparepart,
            ];
            app('UpdateIsgantiSparepartStatus')->execute($dto);
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex) {
            DB::rollBack();
            if (request()->ip() == '127.0.0.1') {
                $message = 'Caught exception: "' . $ex->getMessage() . '" on line ' . $ex->getLine() . ' of ' . $ex->getFile();
            } else {
                $message = $ex->getMessage();
            }
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 500);
        }
    }

    public function approveOrRejectMaintenanceAsset (ApproveOrRejectMaintenanceAssetRequest $req) {

        $req->merge([
            'manager_uuid' => auth()->user()->uuid,
            'approved_by' => auth()->user()->id,
            'rejected_by' => auth()->user()->id
        ]);

        $result = app('ApproveOrRejectMaintenanceAsset')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }


    // public function finishMaintenanceAsset (FinishMaintenanceAssetRequest $req) {
    //     $dto = [
    //         'maintenance_asset_uuid' => $req->maintenance_asset_uuid,
    //         'remark' => $req->remark,
    //         'pending_remark' => $req->pending_remark,
    //         'status_id' => 3,
    //         'reports' => $req->reports,
    //     ];
    //     $result = app('UpdateMaintenanceAssetReport')->execute($dto);

    //     return response()->json([
    //         'success' => ( isset($result['error']) ? false : true ),
    //         'message' => $result['message'],
    //         'data' => $result['data'],
    //         'pagination' => $result['pagination'] ?? []
    //     ], $result['response_code']);
    // }

    public function history (HistoryMaintenanceAssetRequest $req) {
        $dto = [
            'maintenance_schedule_uuid' => $req->maintenance_schedule_uuid,
            'search_param' => $req->search_param,
            'per_page' => $req->per_page,
            'page' => $req->page,
            'sort_by' => $req->sort_by,
            'sort_type' => $req->sort_type,
            'maintenance_asset_status_id' => 5,
            'date_filter' => $req->date_filter,
            'month_filter' => $req->month_filter,
            'year_filter' => $req->year_filter,
            'maintenance_type_id' => $req->maintenance_type_id,
            'site_asset_uuid' => $req->site_asset_uuid,
        ];

        if (auth()->user()->userRole->role_id == 3) {
            $dto['site_id_in'] = auth()->user()->arrayOfSiteAccess();
        }

        if (auth()->user()->userRole->role_id == 2) {
            $dto['technician_id_history'] = auth()->user()->id;
        }

        $result = app('GetMaintenanceAsset')->execute($dto);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function setIsGantiSparepartMaintenanceAsset (SetIsGantiSparepartMaintenanceAssetRequest $req) {
        $dto = [
            'maintenance_asset_uuid' => $req->maintenance_asset_uuid,
            'is_ganti_sparepart' => $req->is_ganti_sparepart,
        ];
        $result = app('UpdateIsgantiSparepartStatus')->execute($dto);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

}
