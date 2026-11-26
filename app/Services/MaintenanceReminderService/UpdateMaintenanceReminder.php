<?php
namespace App\Services\MaintenanceReminderService;

use App\Models\MaintenanceReminder;
use App\Models\ReminderType;
use App\Models\Site;
use App\Models\SiteAsset;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class UpdateMaintenanceReminder extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $maintenance_reminder =  MaintenanceReminder::find($dto['maintenance_reminder_id']);

        $maintenance_reminder->site_id = $dto['site_id'] ?? $maintenance_reminder->site_id;
        $maintenance_reminder->site_asset_id = $dto['site_asset_id'] ?? $maintenance_reminder->site_asset_id;
        $maintenance_reminder->reminder_type_id = $dto['reminder_type_id'] ?? $maintenance_reminder->reminder_type_id;
        $maintenance_reminder->reminder_date = $dto['reminder_date'] ?? $maintenance_reminder->reminder_date;
        $maintenance_reminder->title = $dto['title'] ?? $maintenance_reminder->title;
        $maintenance_reminder->text = $dto['text'] ?? $maintenance_reminder->text;

        $this->prepareAuditUpdate($maintenance_reminder);

        $maintenance_reminder->save();

        $this->results['message'] = "Maintenance reminder successfully updated";
        $this->results['data'] = $maintenance_reminder;
    }

    public function prepare ($dto) {
        $dto['maintenance_reminder_id'] = $this->findIdByUuid(MaintenanceReminder::query(), $dto['maintenance_reminder_uuid']);
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        $dto['reminder_type_id'] = $this->findIdByUuid(ReminderType::query(), $dto['reminder_type_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_reminder_uuid' => [ 'required','uuid', new ExistsUuid('maintenance_reminders') ],
            'site_uuid' => [ 'required','uuid', new ExistsUuid('sites') ],
            'site_asset_uuid' => [ 'required','uuid', new ExistsUuid('site_assets') ],
            'reminder_type_uuid' => [ 'required','uuid', new ExistsUuid('reminder_types') ],
            'reminder_date' => [ 'required'],
            'title' => [ 'required'],
            'text' => [ 'required','min:5'],
        ];
    }

    public function messages ($dtos) {
        return [
            'site_uuid.required' => 'Site required',
            'site_asset_uuid.required' => 'Site required',
            'reminder_type_uuid.required' => 'Site required',
        ];
    }

}
