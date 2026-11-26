<?php

namespace Tests\Unit\Security\MasterData\CheckUpTemplate;

use App\Models\Security\MasterData\CheckUpTemplate;
use App\Models\Security\MasterData\CheckUpTemplateItem;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class RemoveSCRCheckUpTemplateServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_remove(): void
    {
        $check_up_template = CheckUpTemplate::factory()->create();
        CheckUpTemplateItem::factory(2)->create([
            'check_up_template_id' => $check_up_template->id,
        ]);

        $dto = [
            'check_up_template_uuid' => $check_up_template->uuid,
            'version' => $check_up_template->version,
        ];

        $results = app('RemoveSCRCheckUpTemplateService')->execute($dto);

        $this->assertEquals('Check Up Template successfully removed.', $results['message']);

        $this->assertDatabaseHas('scr_md_check_up_templates', [
            'uuid' => $check_up_template->uuid,
            'is_active' => false,
            'deleted_at' => time(),
        ]);
        $this->assertDatabaseCount('scr_md_check_up_template_items', 0);
    }
}
