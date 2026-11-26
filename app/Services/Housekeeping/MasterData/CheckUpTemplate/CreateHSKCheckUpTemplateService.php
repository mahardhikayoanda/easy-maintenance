<?php

namespace App\Services\Housekeeping\MasterData\CheckUpTemplate;

use App\Enums\MasterData\CheckUpTemplateStatus;
use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Models\Site;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Validation\Rule;

class CreateHSKCheckUpTemplateService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $check_up_template = app('StoreHSKCheckUpTemplateService')->execute([
            'site_uuid' => $dto['site_uuid'],
            'area_location_uuid' => $dto['area_location_uuid'],
            'area_uuid' => $dto['area_uuid'],
            'name' => $dto['name'],
            'code' => $dto['code'],
            'description' => $dto['description'] ?? null,
            'status' => $dto['status']
        ], true)['data'];

        foreach($dto['check_up_items'] as $check_up_item_uuid) {
            app('StoreHSKCheckUpTemplateItemService')->execute([
                'check_up_template_id' => $check_up_template->id,
                'check_up_item_uuid' => $check_up_item_uuid
            ], true);
        }

        $this->results['data'] = $check_up_template;
        $this->results['message'] = 'Check Up Template successfully created.';
    }

    public function prepare($dto)
    {
        if (collect($dto['check_up_items'])->duplicates()->isNotEmpty())
            throw new \Exception('Duplicate Check Up Items found.');

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'site_uuid' => ['required', 'uuid', new ExistsUuid(new Site)],
            'area_location_uuid' => ['required', 'uuid', new ExistsUuid(new AreaLocation)],
            'area_uuid' => ['required', 'uuid', new ExistsUuid(new Area)],

            'name' => ['required', 'string', new UniqueData('hsk_md_check_up_templates', 'name')],
            'code' => ['required', 'string', new UniqueData('hsk_md_check_up_templates', 'code')],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::enum(CheckUpTemplateStatus::class)],

            'check_up_items' => ['required', 'array'],
            'check_up_items.*' => ['required', 'uuid', new ExistsUuid(new CheckUpItem)],
        ];
    }
}
