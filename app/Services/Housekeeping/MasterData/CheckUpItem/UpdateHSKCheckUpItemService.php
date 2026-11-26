<?php

namespace App\Services\Housekeeping\MasterData\CheckUpItem;

use App\Enums\MasterData\CheckUpItemStatus;
use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Validation\Rule;

class UpdateHSKCheckUpItemService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = CheckUpItem::find($dto['check_up_item_id']);

        // area mapping moved to Edit service (multiple areas support)
        $model->title = $dto['title'] ?? $model->title;
        $model->code = $dto['code'] ?? $model->code;
        $model->description = $dto['description'] ?? $model->description;
        $model->status = $dto['status'] ?? $model->status;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Check Up Item successfully updated.';
    }

    public function prepare($dto)
    {
        if(isset($dto['check_up_item_uuid']))
            $dto['check_up_item_id'] = $this->findIdByUuid(CheckUpItem::query(), $dto['check_up_item_uuid']);

        // area_uuid array is handled by EditHSKCheckUpItemService
        return $dto;
    }

    public function rules($dto)
    {
        return [
            // area mapping moved to Edit service for multiple areas
            'check_up_item_id' => ['nullable', 'integer', new ExistsId(new CheckUpItem)],
            'check_up_item_uuid' => ['required_without:check_up_item_id', 'uuid', new ExistsUuid(new CheckUpItem)],

            'title' => ['nullable', 'string'],
            'code' => ['nullable', 'string', new UniqueData('hsk_md_check_up_items', 'code', $dto['check_up_item_id'] ?? $dto['check_up_item_uuid'])],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', Rule::enum(CheckUpItemStatus::class)],

            'version' => ['required', 'integer'],
        ];
    }
}
