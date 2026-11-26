<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\MaintenanceAsset\GetTechnicianRequest;
use App\Http\Requests\Api\MaintenanceSchedule\HistoryMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceSchedule\CheckIfAssetHaveScheduleTechnicianRequest;
use App\Http\Requests\Api\MaintenanceSchedule\CreateComplaintMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceSchedule\CreateMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceSchedule\DeleteMaintenanceScheduleByDateRangeRequest;
use App\Http\Requests\Api\MaintenanceSchedule\DownloadPDFMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceSchedule\EditMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceSchedule\GetMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceSchedule\MultipleAsset\FinishOrRejectMultipleAssetMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceSchedule\MultipleAsset\PendingMultipleAssetMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceSchedule\MultipleAsset\RequestApprovalMultipleAssetMaintenanceScheduleRequest;
use App\Http\Requests\Api\MaintenanceSchedule\MultipleAsset\StartMultipleAssetMaintenanceScheduleRequest;
use App\Http\Resources\GetAvailableTechnicianResource;
use App\Models\MaintenanceAsset;
use App\Models\MaintenanceSchedule;
use App\Models\TechnicianOnAssetMaintenance;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MaintenanceScheduleController extends Controller
{

    public function createMaintenanceSchedule (CreateMaintenanceScheduleRequest $req) {

        $req->merge([
            'manager_uuid' => auth()->user()->uuid,
            'technicians' => explode(',',$req->technicians)
        ]);
        $result = app('CreateMaintenanceSchedule')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function editMaintenanceschedule (EditMaintenanceScheduleRequest $req) {

        $result = app('UpdateMaintenanceSchedule')->execute($req->all());

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function get(GetMaintenanceScheduleRequest $req) {
        $format_data = function ($dt) {
            $count = $dt->maintenanceAsset->count();
            // ($dt->maintenanceType->id == 1) ? $count . " aset" :
            return  [
                'maintenance_schedule_uuid' => $dt->uuid,
                'site_name' => $dt->site->name,
                'site_address' => $dt->site->address,
                'technician' => $dt->maintenanceAsset[0]->technician,
                'asset' => $dt->maintenanceAsset->map(function ($item) {
                    return [
                        'uuid' => $item->siteAsset->uuid,
                        'name' => $item->siteAsset->name,
                        'type' => $item->siteAsset->asset_type,
                        'asset_location' => $item->siteAsset->asset_location,
                        'technician' => $item->user->name ?? null,
                        'start_at' => $item->start_at,
                        'finish_at' => $item->finish_at,
                        'approved_at' => $item->approved_at,
                        'rejected_at' => $item->rejected_at,
                        'approved_by' => $item->user->name ?? null,
                        'rejected_by' => $item->user->name ?? null,
                    ];
                }),
                'datetime' => $dt->datetime,
                'maintenance_status_id' => (int) $dt->status,
                'maintenance_status' => $dt->maintenance_status,
                'maintenance_type_id' => $dt->maintenanceType->id,
                'maintenance_type' => $dt->maintenanceType->name,
                'highlight_code' => $dt->highlight_code,
                'maintenance_title_id' => $dt->maintenance_title_id,
                'maintenance_title' => $dt->maintenanceTitle->title ?? null,
                'maintenance_recurrence_type_id' => $dt->maintenanceTitle->maintenance_recurrence_type_id ?? null,
                'maintenance_recurrence_type' => $dt->maintenanceTitle->maintenanceRecurrenceType->name ?? null
            ];
        };

        $dto = [
            'maintenance_schedule_uuid' => $req->maintenance_schedule_uuid,
            'maintenance_type_id' => $req->maintenance_type_id,
            'maintenance_type_uuid' => $req->maintenance_type_uuid,
            'maintenance_title_uuid' => $req->maintenance_title_uuid,
            'site_uuid' => $req->site_uuid,
            'maintenance_status' => $req->maintenance_status,
            'search_param' => $req->search_param,
            'per_page' => $req->per_page,
            'date_filter' => $req->date_filter,
            'month_filter' => $req->month_filter,
            'year_filter' => $req->year_filter,
            'page' => $req->page,
            'with_pagination' => true,
            'is_get' => true,
            'not_null_datetime' => true,
            'sort_by' => $req->sort_by,
            'sort_type' => $req->sort_type
        ];

        if (auth()->user()->userRole->role_id == 2) {
            $dto['technician_id'] = auth()->user()->id;
        } else{
            $dto['site_id_in'] = auth()->user()->arrayOfSiteAccess();
        }

        $result = app('GetMaintenanceSchedule')->execute($dto);

        $data = (isset($result['data'][0])) ?
        $result['data']->transform(function ($dt) use ($format_data) {
            return $format_data($dt);
        }) : ( (isset($result['data']['uuid'])) ? $format_data($result['data']) : [] );


        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $data,
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function checkIfAssetHaveScheduleTechnician (CheckIfAssetHaveScheduleTechnicianRequest $req) {
        $input_dto = [
            'maintenance_schedule_uuid' => $req->maintenance_schedule_uuid,
            'site_asset_uuid' => $req->site_asset_uuid,
            'technician_uuid' => auth()->user()->uuid,
            'with_site_asset_data' => true
        ];

        $result = app('CheckIfAssetHaveSchedule')->execute($input_dto);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function createComplaintMaintenanceSchedule (CreateComplaintMaintenanceScheduleRequest $req) {

        $input_dto = [
            'site_asset_uuid' => $req->site_asset_uuid,
            'other_information' => $req->other_information,
            'problem_note' => $req->problem_note,
            'photo' => $req->photo,
            'manager_uuid' => auth()->user()->uuid,
            "other_information" => $req->other_information,
            "problem_note" => $req->problem_note,
            'technicians' => $req->technicians,
            'datetime' => (int) $req->datetime,
        ];

        $result = app('CreateComplaintMaintenanceSchedule')->execute($input_dto);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function updateMaintenanceStatusDev (Request $req,$type=1) {
        if ($type == 1) {
            return MaintenanceSchedule::where('uuid', $req->uuid)->update([
                'status' => $req->status
            ]);
        } else {
            return MaintenanceAsset::where('uuid', $req->uuid)->update([
                'maintenance_asset_status_id' => $req->status
            ]);
        }
    }

    // public function finish (FinishMaintenanceScheduleRequest $req) {
    //     $input_dto = [
    //         'maintenance_schedule_uuid' => $req->maintenance_schedule_uuid,
    //     ];

    //     $result = app('FinishMaintenanceSchedule')->execute($input_dto);

    //     return response()->json([
    //         'success' => ( isset($result['error']) ? false : true ),
    //         'message' => $result['message'],
    //         'data' => $result['data'],
    //         'pagination' => $result['pagination'] ?? []
    //     ], $result['response_code']);
    // }

    public function history (HistoryMaintenanceScheduleRequest $req) {
        $dto = [
            'maintenance_schedule_uuid' => $req->maintenance_schedule_uuid,
            'search_param' => $req->search_param,
            'per_page' => $req->per_page,
            'page' => $req->page,
            'status' => 5,
            'date_filter' => $req->date_filter,
            'maintenance_type_id' => $req->maintenance_type_id
        ];
        if (auth()->user()->userRole->role_id == 3) {
            $dto['site_id_in'] = auth()->user()->arrayOfSiteAccess();
        }

        if (auth()->user()->userRole->role_id == 2) {
            $dto['technician_id'] = auth()->user()->id;
        }

        $result = app('GetMaintenanceSchedule')->execute($dto);

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $result['data'],
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function technicianTodayAttendance(GetTechnicianRequest $request)
    {
        $request->merge([
            // 'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'absent_datetime' => now()->startOfDay()->timestamp
        ]);
        $results = app('ListTechnicianAttendanceTodayService')->execute($request->all());

        return response()->json([
            'success' => isset($results['error']) ? false : true,
            'message' => $results['message'],
            'data' => $results['data'],
            'pagination' => $results['pagination'] ?? null,
        ], $results['response_code']);
    }

    public function getTechnician (GetTechnicianRequest $req) {

        $result = app('GetAvailableTechnician')->execute($req->all());
        if ($result['data'] !== null){
            $data = GetAvailableTechnicianResource::collection($result['data']);
        } else {
            $data = null;
        }

        return response()->json([
            'success' => ( isset($result['error']) ? false : true ),
            'message' => $result['message'],
            'data' => $data,
            'pagination' => $result['pagination'] ?? []
        ], $result['response_code']);
    }

    public function downloadPDF (DownloadPDFMaintenanceScheduleRequest $req,$maintenance_schedule_uuid,$maintenance_asset_uuid) {
        $req->merge([
            'maintenance_schedule_uuid' => $maintenance_schedule_uuid,
            'maintenance_asset_uuid' => $maintenance_asset_uuid,
        ]);

        $data = app('GetMaintenanceAsset')->execute($req->all());

        $qr_image = app('GenerateQrImage')->execute([
            'site_asset_uuid' => $data['data']->siteAsset->uuid
        ]);

        $asset_name = $data['data']->siteAsset->name;

        // return view('pdf.maintenance_schedule.daily_site_report', ['data' => $data['data']]);
        $pdf = PDF::loadView('pdf.maintenance_asset.maintenance_asset_report', [
            'data' => $data['data'],
            'qr_image' => $qr_image['data']
        ]
        );
        return $pdf->download("maintenance-$asset_name-report.pdf");
    }


    // MULTIPLE ASSET
    public function startSchedule (StartMultipleAssetMaintenanceScheduleRequest $req) 
    {
        try {
            DB::beginTransaction();
            $req->merge([
                'maintenance_asset_uuid' => $req->maintenance_asset_uuid,
                'technician_id' => auth()->user()->id,
                'is_start' => $req->is_start ? true : false,
                'technicians' => $req->technicians
            ]);

            $result = app('StartMultipleAssetMaintenanceSchedule')->execute($req->all());
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex ) {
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

    public function pendingSchedule (PendingMultipleAssetMaintenanceScheduleRequest $req) 
    {
        try {
            DB::beginTransaction();
            $req->merge([
                'maintenance_asset_uuid' => $req->maintenance_asset_uuid,
                'technician_id' => auth()->user()->id
            ]);

            $result = app('PendingMultipleAssetMaintenanceSchedule')->execute($req->all());
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex ) {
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

    public function requestApprovalMultipleAssetMaintenanceSchedule (RequestApprovalMultipleAssetMaintenanceScheduleRequest $req) 
    {
        try {
            DB::beginTransaction();
            $req->merge([
                'maintenance_asset_uuid' => $req->maintenance_asset_uuid,
                'technician_id' => auth()->user()->id
            ]);

            $result = app('RequestApprovalMultipleAssetMaintenanceSchedule')->execute($req->all());
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex ) {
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

    public function finishOrRejectSchedule (FinishOrRejectMultipleAssetMaintenanceScheduleRequest $req) 
    {
        try {
            DB::beginTransaction();
            $req->merge([
                'maintenance_asset_uuid' => $req->maintenance_asset_uuid,
                'manager_id' => auth()->user()->id
            ]);

            $result = app('ApproveOrRejectMultipleAssetMaintenanceSchedule')->execute($req->all());
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex ) {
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

    public function deleteByDateRange (DeleteMaintenanceScheduleByDateRangeRequest $req) 
    {
        try {
            DB::beginTransaction();
            $result = app('DeleteMaintenanceScheduleByDateRange')->execute($req->all());
            DB::commit();

            return response()->json([
                'success' => ( isset($result['error']) ? false : true ),
                'message' => $result['message'],
                'data' => $result['data'],
                'pagination' => $result['pagination'] ?? []
            ], $result['response_code']);

        } catch (\Exception $ex ) {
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

    // // for sync DB to new rule in branch v2.1.0 multiple asset (CHECK FIRST)
    // public function transferTechnicianWhoInChargeToTechnicianOn (Request $req) 
    // {
    //     try {
    //         DB::beginTransaction();

    //         $finished_assets = MaintenanceAsset::whereHas('maintenanceSchedule', function ($dt) {
    //             $dt->whereNotIn('status', [1])->where('deleted_at', null);
    //         })->whereNotIn('maintenance_asset_status_id', [1])
    //         ->where('deleted_at', null)
    //         ->where('technician_id', '!=', null)
    //         ->orderBy('id')
    //         ->get();

    //         foreach ($finished_assets as $item){
    //             $check = TechnicianOnAssetMaintenance::where('technician_id', $item->technician_id)
    //             ->where('maintenance_asset_id', $item->id)->first();
                
    //             if ($check == null) {
    //                 TechnicianOnAssetMaintenance::create([
    //                     'maintenance_asset_id' => $item->id,
    //                     'technician_id' => $item->technician_id
    //                 ]);
    //             }

    //         }

    //         DB::commit();

    //         return 'mantap';

    //     } catch (\Exception $ex ) {
    //         DB::rollBack();
            
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'walah',
    //         ], 500);
    //     }
    // }
}
