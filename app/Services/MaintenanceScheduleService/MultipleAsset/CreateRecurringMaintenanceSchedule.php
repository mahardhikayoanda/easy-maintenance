<?php
namespace App\Services\MaintenanceScheduleService\MultipleAsset;

use App\Models\MaintenanceAsset;
use App\Models\MaintenanceRecurrenceType;
use App\Models\SiteAsset;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class CreateRecurringMaintenanceSchedule extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $title = app('StoreMaintenanceTitle')->execute([
            'site_uuid' => $dto['site_uuid'],
            'maintenance_recurrence_type_uuid' => isset($dto['maintenance_recurrence_type_uuid']) ? $dto['maintenance_recurrence_type_uuid'] : null,
            'manager_id' => $dto['manager_id'],
            'title' => $dto['title'],
            'description' => $dto['description'] ?? null,
            'start_date' => $dto['start_date'],
            'end_date' => $dto['end_date'],
            'time' => $dto['time'],
            'weekly_recurrence_type' => $dto['weekly_recurrence_type'] ?? null,
        ], true);

        $mt_schedule_ids = [];
        foreach ($dto['datetimes'] as $datetime){
            $notif = false;
            if ($datetime - $dto['datetime_start_today'] < 86400) {
                $notif = true;
            }

            // note: service StoreMaintenanceSchedule TIDAK store technician ke tabel technician_on_asset_maintenances.
            // agar tidak mengubah banyak, di service StoreMaintenanceSchedule tidak langsung assign teknisi ke asset seperti 
            // bentuk inputan. hal itu dilakukan terpisah.
            
            $maintenance_schedule = app('StoreMaintenanceSchedule')->execute([
                'site_uuid' => $dto['site_uuid'],
                'maintenance_title_uuid' => $title['data']->uuid,
                'maintenance_type_id' => 1,
                'site_assets' => $dto['site_asset_uuids'],
                'technicians' => $dto['technicians'],
                'datetime' => (int) $datetime,
                'manager_id' => $dto['manager_id'],
                'send_notif' => $notif
            ],true);
            array_push($mt_schedule_ids,$maintenance_schedule['data']->id);
        }

        // input ke tabel technician_on_asset_maintenances, as implied in site_assets array of objects.
        foreach ($dto['site_assets'] as $item){
            $maintenance_assets = MaintenanceAsset::whereIn('maintenance_schedule_id', $mt_schedule_ids)
            ->where('site_asset_id', $this->findIdByUuid(SiteAsset::query(), $item['uuid']))->get();

            foreach ($maintenance_assets as $i){
                $assigned_tcn = explode(',',$item['technicians']);
                foreach ($assigned_tcn as $tcn){
                    app('AddTechnicianOnMaintenanceAsset')->execute([
                        'technician_uuid' => $tcn,
                        'maintenance_asset_uuid' => $i->uuid
                    ], true);
                }
            }
        }
        

        $this->results['data'] = $title['data'];
        $this->results['message'] = "Recurring Maintenance successfully created";
    }

    public function prepare ($dto) {
        $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        $dto['maintenance_recurrence_type_id'] = $this->findIdByUuid(MaintenanceRecurrenceType::query(), $dto['maintenance_recurrence_type_uuid']);

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        // array teknisi dan site asset untuk input service StoreMaintenanceSchedule
        $obj = collect($dto['site_assets']);
        $technicians = $obj->pluck('technicians')->toArray();
        $dto['technicians'] = array_unique(explode(',',implode(',',$technicians)));

        $dto['site_asset_uuids'] = $obj->pluck('uuid')->toArray();
        return $dto;
    }

    public function rules ($dto) {
        return [
            'manager_uuid' => ['required','uuid', new ExistsUuid('users')],
            'maintenance_recurrence_type_uuid' => ['required','uuid', new ExistsUuid('maintenance_recurrence_types')],
            'weekly_recurrence_type' => ['nullable', 'string'],
            'site_assets' => [Rule::requiredIf(function  () {
                return !isset($dto->qr_string) or empty($dto->qr_string);
            }), 'array'],
            'datetimes' => ['required','array'],
            'datetimes.*' => ['required','numeric'],
            'description' => ['nullable','string'],
        ];
    }

    public function messages ($dtos) {
        return [];
    }

}