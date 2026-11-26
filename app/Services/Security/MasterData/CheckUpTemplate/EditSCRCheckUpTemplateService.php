<?php

namespace App\Services\Security\MasterData\CheckUpTemplate;

use App\Enums\MasterData\CheckUpTemplateStatus;
use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use App\Models\Security\MasterData\CheckUpItem;
use App\Models\Security\MasterData\CheckUpTemplate;
use App\Models\Site;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Validation\Rule;

class EditSCRCheckUpTemplateService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $check_up_template = app('UpdateSCRCheckUpTemplateService')->execute([
            'check_up_template_id' => $dto['check_up_template']->id,
            'site_uuid' => $dto['site_uuid'],
            'area_location_uuid' => $dto['area_location_uuid'],
            'area_uuid' => $dto['area_uuid'],
            'name' => $dto['name'],
            'code' => $dto['code'],
            'description' => $dto['description'] ?? null,
            'status' => $dto['status'],
            'version' => $dto['version'],
        ], true)['data'];

        $existing_conditions = $dto['check_up_template']->checkUpTemplateItems->pluck('checkUpItem.uuid')->toArray();

        $to_delete = array_diff($existing_conditions, $dto['check_up_items']);
        foreach($to_delete as $check_up_item_uuid) {
            app('DeleteSCRCheckUpTemplateItemService')->execute([
                'check_up_template_id' => $check_up_template->id,
                'check_up_item_uuid' => $check_up_item_uuid
            ], true);
        }

        $to_add = array_diff($dto['check_up_items'], $existing_conditions);
        foreach($to_add as $check_up_item_uuid) {
            app('StoreSCRCheckUpTemplateItemService')->execute([
                'check_up_template_id' => $check_up_template->id,
                'check_up_item_uuid' => $check_up_item_uuid
            ], true);
        }

        $this->results['data'] = $check_up_template;
        $this->results['message'] = 'Check Up Template successfully edited.';
    }

    public function prepare($dto)
    {
        if (collect($dto['check_up_items'])->duplicates()->isNotEmpty())
            throw new \Exception('Duplicate Check Up Items found.');

        $dto['check_up_template'] = CheckUpTemplate::where('uuid', $dto['check_up_template_uuid'])
            ->with([
                'checkUpTemplateItems.checkUpItem'
            ])
            ->first();

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'check_up_template_uuid' => ['required', 'uuid', new ExistsUuid(new CheckUpTemplate)],
            'site_uuid' => ['required', 'uuid', new ExistsUuid(new Site)],
            'area_location_uuid' => ['required', 'uuid', new ExistsUuid(new AreaLocation)],
            'area_uuid' => ['required', 'uuid', new ExistsUuid(new Area)],

            'name' => ['nullable', 'string', new UniqueData('scr_md_check_up_templates', 'name', $dto['check_up_template_id'] ?? $dto['check_up_template_uuid'])],
            'code' => ['nullable', 'string', new UniqueData('scr_md_check_up_templates', 'code', $dto['check_up_template_id'] ?? $dto['check_up_template_uuid'])],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::enum(CheckUpTemplateStatus::class)],
            'version' => ['required', 'integer'],

            'check_up_items' => ['required', 'array'],
            'check_up_items.*' => ['required', 'uuid', new ExistsUuid(new CheckUpItem)],
        ];
    }
}
