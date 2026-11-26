<?php

namespace Database\Seeders\Backup;

use App\Models\MaintenanceSchedule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Helpers\Generate;
use App\Models\TechnicianWhoInChargeOfMaintenance;

class MaintenanceScheduleDataAdjustmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $maintenance_schedules = MaintenanceSchedule::all();
        try {
            DB::beginTransaction();
            foreach ($maintenance_schedules as $maintenance_schedule) {
                if ($maintenance_schedule->maintenanceAsset->count() > 1) {            
                    foreach ($maintenance_schedule->maintenanceAsset as $index => $maintenance_asset) {
                        if ($index != 0) {
                            $dt = MaintenanceSchedule::create([
                                "uuid"=> Generate::uuid(),
                                "site_id"=> $maintenance_schedule->site_id,
                                "manager_id"=> $maintenance_schedule->manager_id,
                                "maintenance_type_id"=> $maintenance_schedule->maintenance_type_id,
                                "maintenance_no"=> $maintenance_schedule->maintenance_no,
                                "site_name"=> $maintenance_schedule->site_name,
                                "site_address"=> $maintenance_schedule->site_address,
                                "datetime"=> $maintenance_schedule->datetime,
                                "status"=> $maintenance_schedule->status,
                                "is_verified"=> $maintenance_schedule->is_verified,
                                "is_pending"=> $maintenance_schedule->is_pending,
                                "is_active"=> $maintenance_schedule->is_active,
                                "version"=> $maintenance_schedule->version,
                                "created_by"=> $maintenance_schedule->created_by,
                                "updated_by"=> $maintenance_schedule->updated_by,
                                "deleted_by"=> $maintenance_schedule->deleted_by,
                                "created_at"=> $maintenance_schedule->created_at,
                                "updated_at"=> $maintenance_schedule->updated_at,
                                "deleted_at"=> $maintenance_schedule->deleted_at
                            ]);
                            foreach ($maintenance_schedule->technicianWhoInChargeOfMaintenance as $technician) {
                                TechnicianWhoInChargeOfMaintenance::create([
                                    'maintenance_schedule_id' => $dt->id,
                                    'technician_id' => $technician->technician_id
                                ]);
                            }
                            $maintenance_asset->maintenance_schedule_id = $dt->id;
                            $maintenance_asset->save();
        
                            MaintenanceSchedule::find($dt->id)->update(['status'=>$maintenance_asset->maintenance_asset_status_id]);
                        }
                    }
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
      
    }
}
