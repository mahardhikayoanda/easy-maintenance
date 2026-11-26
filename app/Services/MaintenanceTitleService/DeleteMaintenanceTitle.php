<?php
namespace App\Services\MaintenanceTitleService;

use App\Models\MaintenanceTitle;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteMaintenanceTitle extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $maintenance_title = MaintenanceTitle::find($dto['maintenance_title_id']);

        $this->results['message'] = "Maintenance title successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($maintenance_title, $dto);
    }

    public function prepare ($dto) {
        $dto['maintenance_title_id'] = $this->findIdByUuid(MaintenanceTitle::query(), $dto['maintenance_title_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_title_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_titles')]
        ];
    }

}
