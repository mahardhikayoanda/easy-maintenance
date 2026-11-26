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

class StoreHSKCheckUpItemService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = new CheckUpItem;

        $model->title = $dto['title'];
        $model->code = $dto['code'];
        $model->description = $dto['description'] ?? null;
        $model->status = $dto['status'];

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Check Up Item successfully stored.';
    }

    public function prepare($dto)
    {
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'title' => ['required', 'string'],
            'code' => ['required', 'string', new UniqueData('hsk_md_check_up_items', 'code')],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::enum(CheckUpItemStatus::class)]
        ];
    }
}
