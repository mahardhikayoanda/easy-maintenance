<?php

namespace Tests\Unit\Security\MasterData\CheckUpItem;

use App\Enums\MasterData\CheckUpItemStatus;
use App\Models\Security\MasterData\CheckUpItem;
use App\Models\Security\MasterData\CheckUpItemCondition;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class EditSCRCheckUpItemServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_edit(): void
    {
        $check_up_item = CheckUpItem::factory()->create();
        CheckUpItemCondition::factory(2)->create([
            'check_up_item_id' => $check_up_item->id,
        ]);

        $dto = [
            'check_up_item_uuid' => $check_up_item->uuid,
            'title' => 'New Title',
            'code' => 'New Code',
            'description' => 'New Description',
            'status' => CheckUpItemStatus::ACTIVE,
            'version' => $check_up_item->version,
            'check_up_item_conditions' => [
                'New Condition 1',
                'New Condition 2'
            ]
        ];

        $results = app('EditSCRCheckUpItemService')->execute($dto, true);

        $this->assertInstanceOf(CheckUpItem::class, $results['data']);
        $this->assertEquals('Check Up Item successfully edited.', $results['message']);

        $this->assertDatabaseHas('scr_md_check_up_items', [
            'uuid' => $check_up_item->uuid,
            'title' => 'New Title',
            'code' => 'New Code',
            'description' => 'New Description',
            'status' => CheckUpItemStatus::ACTIVE,
            'version' => 1
        ]);

        $this->assertDatabaseCount('scr_md_check_up_item_conditions', 2);
        $this->assertDatabaseHas('scr_md_check_up_item_conditions', [
            'check_up_item_id' => $check_up_item->id,
            'condition' => 'New Condition 1'
        ]);
        $this->assertDatabaseHas('scr_md_check_up_item_conditions', [
            'check_up_item_id' => $check_up_item->id,
            'condition' => 'New Condition 2'
        ]);
    }
}
