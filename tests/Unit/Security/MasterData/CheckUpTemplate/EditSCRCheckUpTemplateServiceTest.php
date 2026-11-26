<?php

namespace Tests\Unit\Security\MasterData\CheckUpTemplate;

use App\Enums\MasterData\CheckUpTemplateStatus;
use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use App\Models\Security\MasterData\CheckUpItem;
use App\Models\Security\MasterData\CheckUpTemplate;
use App\Models\Security\MasterData\CheckUpTemplateItem;
use App\Models\Site;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class EditSCRCheckUpTemplateServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_edit(): void
    {
        $check_up_template = CheckUpTemplate::factory()->create();
        $check_up_items = CheckUpItem::factory(2)->create();
        CheckUpTemplateItem::factory()->create([
            'check_up_template_id' => $check_up_template->id,
            'check_up_item_id' => $check_up_items[0]->id
        ]);

        $site = Site::factory()->create();
        $area_location = AreaLocation::factory()->create();
        $area = Area::factory()->create();

        $dto = [
            'check_up_template_uuid' => $check_up_template->uuid,
            'site_uuid' => $site->uuid,
            'area_location_uuid' => $area_location->uuid,
            'area_uuid' => $area->uuid,
            'name' => 'Updated Check Up Template',
            'code' => 'updated_check_up_template',
            'description' => 'This is an updated description for the check up template.',
            'status' => CheckUpTemplateStatus::ACTIVE,
            'version' => $check_up_template->version,
            'check_up_items' =>[$check_up_items[1]->uuid],
        ];

        $results = app('EditSCRCheckUpTemplateService')->execute($dto);

        $this->assertInstanceOf(CheckUpTemplate::class, $results['data']);
        $this->assertEquals('Check Up Template successfully edited.', $results['message']);

        $this->assertDatabaseHas('scr_md_check_up_templates', [
            'uuid' => $check_up_template->uuid,
            'site_id' => $site->id,
            'area_location_id' => $area_location->id,
            'area_id' => $area->id,
            'name' => 'Updated Check Up Template',
            'code' => 'updated_check_up_template',
            'description' => 'This is an updated description for the check up template.',
            'status' => CheckUpTemplateStatus::ACTIVE,
            'version' => 1,
        ]);

        $this->assertDatabaseCount('scr_md_check_up_template_items', 1);
        $this->assertDatabaseHas('scr_md_check_up_template_items', [
            'check_up_template_id' => $check_up_template->id,
            'check_up_item_id' => $check_up_items[1]->id
        ]);
    }
}
