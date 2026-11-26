<?php
namespace App\Services\MaintenanceReminderService;

use App\Models\MaintenanceReminder;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteMaintenanceReminder extends DefaultService implements ServiceInterface {


    public function process ($dto) {

        $dto = $this->prepare($dto);

        $site_asset = MaintenanceReminder::find($dto['maintenance_reminder_id']);

        $this->results['message'] = "Maintenance reminder successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($site_asset, $dto);

    }

    public function prepare ($dto) {
        $dto['maintenance_reminder_id'] = $this->findIdByUuid(MaintenanceReminder::query(), $dto['maintenance_reminder_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_reminder_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_reminders')]
        ];
    }

}
