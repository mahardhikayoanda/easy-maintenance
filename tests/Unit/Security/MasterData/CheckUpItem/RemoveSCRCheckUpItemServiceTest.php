<?php

namespace Tests\Unit\Security\MasterData\CheckUpItem;

use App\Models\Security\MasterData\CheckUpItem;
use App\Models\Security\MasterData\CheckUpItemCondition;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class RemoveSCRCheckUpItemServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_remove(): void
    {
        $check_up_item = CheckUpItem::factory()->create();
        CheckUpItemCondition::factory(2)->create([
            'check_up_item_id' => $check_up_item->id
        ]);

        $dto = [
            'check_up_item_uuid' => $check_up_item->uuid,
            'version' => $check_up_item->version,
        ];

        $results = app('RemoveSCRCheckUpItemService')->execute($dto);

        $this->assertEquals('Check Up Item successfully removed.', $results['message']);

        $this->assertDatabaseHas('scr_md_check_up_items', [
            'id' => $check_up_item->id,
            'is_active' => false,
            'deleted_at' => time(),
        ]);
        $this->assertDatabaseCount('scr_md_check_up_item_conditions', 0);
    }
}
