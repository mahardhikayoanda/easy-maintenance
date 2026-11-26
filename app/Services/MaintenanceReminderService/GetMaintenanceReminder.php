<?php
namespace App\Services\MaintenanceReminderService;

use App\Models\MaintenanceReminder;
use App\Models\ReminderType;
use App\Models\Site;
use App\Models\SiteAsset;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class GetMaintenanceReminder extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = MaintenanceReminder::where('deleted_at',null)->with('site','siteAsset','reminderType');

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('title','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('reminder_no','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereIn('site_id', $dto['site_id_in']);
        }

        if (isset($dto['reminder_date_range'])) {
            $date = explode(' to ', $dto['reminder_date_range']);

            if (!isset($date[1])) {
                    $model->where(function ($q) use ($dto,$date) {
                        $date1 = $date[0];
                        $q->where(function($q) use ($date1) {
                            $q->where('reminder_date',">=",  $date1)->where('reminder_date','<', $date1+86400);
                        });
                    });


            }else  {
                $model->where(function ($q) use ($dto,$date) {
                    $date1 = $date[0];
                    $q->where('reminder_date','>=',  $date1);
                });
                $model->where(function ($q) use ($dto,$date) {
                    $date2 = $date[1];
                    $q->where('reminder_date','<',  $date2+86400);
                });
            }

        }

        if (isset($dto['site_uuid'])) {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $model->where('site_id', $site_id);
        }

        // if (isset($dto['site_asset_uuid']) and $dto['reminder_type_uuid'] != null) {
        //     $site_asset_id = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        //     $model->where('site_asset_id', $site_asset_id);
        // }

        if (isset($dto['site_asset_uuid']) and $dto['site_asset_uuid'] != null and $dto['site_asset_uuid'] != 'null') {
            $site_asset_id = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
            $model->where('site_asset_id', $site_asset_id);
        }

        if (isset($dto['reminder_type_uuid']) and $dto['reminder_type_uuid'] != 'null') {
            $reminder_type_id = $this->findIdByUuid(ReminderType::query(), $dto['reminder_type_uuid']);
            $model->where('reminder_type_id', $reminder_type_id);
        }

        if (isset($dto['maintenance_reminder_uuid']) and $dto['maintenance_reminder_uuid'] != '') {
            $model->where('uuid', $dto['maintenance_reminder_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }
            $data = $model->get();
        }

        $this->results['message'] = "Maintenance Reminder successfully fetched";
        $this->results['data'] = $data;
    }

}
