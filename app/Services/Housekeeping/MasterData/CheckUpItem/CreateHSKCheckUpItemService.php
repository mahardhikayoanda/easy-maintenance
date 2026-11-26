<?php

namespace App\Services\Housekeeping\MasterData\CheckUpItem;

use App\Enums\MasterData\CheckUpItemStatus;
use App\Models\Housekeeping\MasterData\Area;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Validation\Rule;

class CreateHSKCheckUpItemService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $check_up_item = app('StoreHSKCheckUpItemService')->execute([
            'title' => $dto['title'],
            'code' => $dto['code'],
            'description' => $dto['description'] ?? null,
            'status' => $dto['status']
        ], true)['data'];

        foreach($dto['check_up_item_conditions'] as $index => $condition) {
            app('StoreHSKCheckUpItemConditionService')->execute([
                'check_up_item_id' => $check_up_item->id,
                'condition' => $condition['condition'],
                'index' => $index
            ], true);
        }

        // attach areas (area_uuid array expected)
        foreach($dto['area_uuid'] as $area_uuid) {
            app('AddAreaToHSKCheckUpItemService')->execute([
                'area_uuid' => $area_uuid,
                'check_up_item_uuid' => $check_up_item->uuid
            ], true);
        }

        $this->results['data'] = $check_up_item;
        $this->results['message'] = 'Check Up Item successfully created.';
    }

    public function prepare($dto)
    {
        if (collect($dto['check_up_item_conditions'])->duplicates()->isNotEmpty())
            throw new \Exception('Duplicate conditions are not allowed.');

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'title' => ['required', 'string'],
            'code' => ['required', 'string', new UniqueData('hsk_md_check_up_items', 'code')],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::enum(CheckUpItemStatus::class)],

            'check_up_item_conditions' => ['required', 'array'],
            'check_up_item_conditions.*.condition' => ['required', 'string'],
        ];
    }
}
