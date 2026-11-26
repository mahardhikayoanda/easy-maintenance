<?php
namespace App\Services\MaintenanceReminderService;

use App\Helpers\Generate;
use App\Models\MaintenanceReminder;
use App\Models\ReminderType;
use App\Models\Site;
use App\Models\SiteAsset;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class StoreMaintenanceReminder extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $maintenance_reminder =  new MaintenanceReminder;

        $maintenance_reminder->reminder_no = $dto['reminder_no'];
        $maintenance_reminder->site_id = $dto['site_id'];
        $maintenance_reminder->site_asset_id = $dto['site_asset_id'];
        $maintenance_reminder->reminder_type_id = $dto['reminder_type_id'];
        $maintenance_reminder->reminder_date = $dto['reminder_date'];
        $maintenance_reminder->title = $dto['title'];
        $maintenance_reminder->text = $dto['text'];

        $this->prepareAuditActive($maintenance_reminder);
        $this->prepareAuditInsert($maintenance_reminder);

        $maintenance_reminder->save();

        $this->results['message'] = "Maintenance reminder successfully stored";
        $this->results['data'] = $maintenance_reminder;
    }

    public function prepare ($dto) {

        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        $dto['reminder_type_id'] = $this->findIdByUuid(ReminderType::query(), $dto['reminder_type_uuid']);

        do {
            $dto['reminder_no'] = Generate::generateRandomNumber(8);
        } while (MaintenanceReminder::where('reminder_no', $dto['reminder_no'])->first() != null);

        return $dto;
    }

    public function rules ($dto) {
        return [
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
