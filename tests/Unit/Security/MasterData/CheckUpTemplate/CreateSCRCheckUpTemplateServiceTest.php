<?php

namespace Tests\Unit\Security\MasterData\CheckUpTemplate;

use App\Enums\MasterData\CheckUpTemplateStatus;
use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use App\Models\Security\MasterData\CheckUpItem;
use App\Models\Security\MasterData\CheckUpTemplate;
use App\Models\Site;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class CreateSCRCheckUpTemplateServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_create(): void
    {
        $site = Site::factory()->create();
        $area_location = AreaLocation::factory()->create();
        $area = Area::factory()->create();
        $check_up_items = CheckUpItem::factory(2)->create();

        $dto = [
            'site_uuid' => $site->uuid,
            'area_location_uuid' => $area_location->uuid,
            'area_uuid' => $area->uuid,
            'name' => 'Template A',
            'code' => 'TEMPLATE_A',
            'description' => 'This is template A',
            'status' => CheckUpTemplateStatus::ACTIVE,
            'check_up_items' => $check_up_items->pluck('uuid')->toArray(),
        ];

        $results = app('CreateSCRCheckUpTemplateService')->execute($dto);

        $this->assertInstanceOf(CheckUpTemplate::class, $results['data']);
        $this->assertEquals('Check Up Template successfully created.', $results['message']);

        $this->assertDatabaseHas('scr_md_check_up_templates', [
            'uuid' => $results['data']->uuid,
            'site_id' => $site->id,
            'area_location_id' => $area_location->id,
            'area_id' => $area->id,
            'name' => 'Template A',
            'code' => 'TEMPLATE_A',
            'description' => 'This is template A',
            'status' => CheckUpTemplateStatus::ACTIVE,
            'version' => 0,
        ]);
        $this->assertDatabaseCount('scr_md_check_up_template_items', 2);
    }
}
