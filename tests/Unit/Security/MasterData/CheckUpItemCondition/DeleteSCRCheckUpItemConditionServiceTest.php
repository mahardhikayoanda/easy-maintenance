<?php

namespace Tests\Unit\Security\MasterData\CheckUpItemCondition;

use App\Models\Security\MasterData\CheckUpItem;
use App\Models\Security\MasterData\CheckUpItemCondition;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class DeleteSCRCheckUpItemConditionServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_delete(): void
    {
        $check_up_item = CheckUpItem::factory()->create();
        $check_up_item_condition = CheckUpItemCondition::factory()->create([
            'check_up_item_id' => $check_up_item->id
        ]);

        $dto = [
            'check_up_item_id' => $check_up_item_condition->check_up_item_id,
            'condition' => $check_up_item_condition->condition,
        ];

        $results = app('DeleteSCRCheckUpItemConditionService')->execute($dto);

        $this->assertEquals('Check Up Item Condition successfully deleted.', $results['message']);

        $this->assertDatabaseMissing('scr_md_check_up_item_conditions', [
            'check_up_item_id' => $check_up_item_condition->check_up_item_id,
            'condition' => $check_up_item_condition->condition,
        ]);
    }
}
