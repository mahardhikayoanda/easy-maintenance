<?php

namespace App\Services\Housekeeping\MasterData\CheckUpItem;

use App\Enums\MasterData\CheckUpItemStatus;
use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Models\Housekeeping\MasterData\CheckUpItemArea;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Validation\Rule;

class EditHSKCheckUpItemService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $check_up_item = app('UpdateHSKCheckUpItemService')->execute([
            'check_up_item_id' => $dto['check_up_item']->id,
            'title' => $dto['title'],
            'code' => $dto['code'],
            'description' => $dto['description'] ?? null,
            'status' => $dto['status'],
            'version' => $dto['version'],
        ], true)['data'];

        $existing_conditions = $dto['check_up_item']->checkUpItemConditions->pluck('condition')->toArray();

        $to_delete = array_diff($existing_conditions, $dto['check_up_item_conditions']);
        foreach($to_delete as $condition) {
            app('DeleteHSKCheckUpItemConditionService')->execute([
                'check_up_item_id' => $check_up_item->id,
                'condition' => $condition
            ], true);
        }

        $to_add = array_diff($dto['check_up_item_conditions'], $existing_conditions);
        foreach($to_add as $condition) {
            app('StoreHSKCheckUpItemConditionService')->execute([
                'check_up_item_id' => $check_up_item->id,
                'condition' => $condition
            ], true);
        }

        // Check Up Item Area (areas are passed as array of area UUIDs)
        $existing_areas = $dto['check_up_item']->checkUpItemAreas->pluck('area.uuid')->toArray();

        $to_delete = array_diff($existing_areas, $dto['area_uuid'] ?? []);
        foreach ($to_delete as $area_uuid) {
            $area_id = $this->findIdByUuid(Area::query(), $area_uuid);
            CheckUpItemArea::where('area_id', $area_id)
                ->where('check_up_item_id', $check_up_item->id)
                ->delete();
        }

        $to_add = array_diff($dto['area_uuid'] ?? [], $existing_areas);
        foreach ($to_add as $area_uuid) {
            app('AddAreaToHSKCheckUpItemService')->execute([
                'check_up_item_uuid' => $dto['check_up_item_uuid'],
                'area_uuid' => $area_uuid
            ], true);
        }

        $this->results['data'] = $check_up_item;
        $this->results['message'] = 'Check Up Item successfully edited.';
    }

    public function prepare($dto)
    {
        if (collect($dto['check_up_item_conditions'])->duplicates()->isNotEmpty())
            throw new \Exception('Duplicate conditions are not allowed.');

        if (isset($dto['area_uuid']) && collect($dto['area_uuid'])->duplicates()->isNotEmpty())
            throw new \Exception('Duplicate areas are not allowed.');

        $dto['check_up_item'] = CheckUpItem::where('uuid', $dto['check_up_item_uuid'])
            ->with([
                'checkUpItemConditions',
                'checkUpItemAreas.area'
            ])
            ->first();

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'check_up_item_uuid' => ['required', 'uuid', new ExistsUuid(new CheckUpItem)],
            'title' => ['required', 'string'],
            'code' => ['required', 'string', new UniqueData('hsk_md_check_up_items', 'code', $dto['check_up_item_uuid'])],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::enum(CheckUpItemStatus::class)],
            'version' => ['required', 'integer'],

            'check_up_item_conditions' => ['required', 'array'],
            'check_up_item_conditions.*' => ['required', 'string'],
            'area_uuid' => ['required', 'array'],
            'area_uuid.*' => ['required', 'uuid', new ExistsUuid(new Area)],
        ];
    }
}
