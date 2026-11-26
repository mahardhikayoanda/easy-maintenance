<?php

namespace App\Services\Security\MasterData\CheckUpItem;

use App\Enums\MasterData\CheckUpItemStatus;
use App\Models\Security\MasterData\Area;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Validation\Rule;

class CreateSCRCheckUpItemService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);
        // return $this->results['data'] = $dto;

        $check_up_item = app('StoreSCRCheckUpItemService')->execute([
            'title' => $dto['title'],
            'code' => $dto['code'],
            'description' => $dto['description'] ?? null,
            'status' => $dto['status']
        ], true)['data'];

        foreach($dto['check_up_item_conditions'] as $index => $condition) {
            app('StoreSCRCheckUpItemConditionService')->execute([
                'check_up_item_id' => $check_up_item->id,
                'condition' => $condition['condition'],
                'index' => $index
            ], true);
        }

        foreach($dto['area_uuid'] as $area_uuid) {
            app('AddAreaToCheckUpItemService')->execute([
                'area_uuid' => $area_uuid,
                'check_up_item_uuid' => $check_up_item->uuid
            ]);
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
            'code' => ['required', 'string', new UniqueData('scr_md_check_up_items', 'code')],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::enum(CheckUpItemStatus::class)],

            'check_up_item_conditions' => ['required', 'array'],
            'check_up_item_conditions.*.condition' => ['required', 'string'],
        ];
    }
}
