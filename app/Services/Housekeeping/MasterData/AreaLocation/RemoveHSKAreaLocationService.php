<?php

namespace App\Services\Housekeeping\MasterData\AreaLocation;

use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveHSKAreaLocationService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        app('DeleteHSKAreaLocationService')->execute([
            'area_location_id' => $dto['area_location']->id,
            'version' => $dto['version'],
        ], true);

        if ($dto['area_location']->areas->isNotEmpty()) {
            foreach ($dto['area_location']->areas as $area) {
                app('DeleteHSKAreaService')->execute([
                    'area_id' => $area->id,
                    'version' => $area->version,
                ], true);
            }
        }

        $this->results['data'] = [];
        $this->results['message'] = 'Area Location successfully removed.';
    }

    public function prepare($dto)
    {
        $dto['area_location'] = AreaLocation::where('uuid', $dto['area_location_uuid'])->first();

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'area_location_uuid' => ['required_without:area_location_id', 'uuid', new ExistsUuid(new AreaLocation)],

            'version' => ['required', 'integer'],
        ];
    }
}
