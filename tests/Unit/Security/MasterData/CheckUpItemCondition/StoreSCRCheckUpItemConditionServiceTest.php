<?php

namespace Tests\Unit\Security\MasterData\CheckUpItemCondition;

use App\Models\Security\MasterData\CheckUpItem;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class StoreSCRCheckUpItemConditionServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_store(): void
    {
        $check_up_item = CheckUpItem::factory()->create();

        $dto = [
            'check_up_item_uuid' => $check_up_item->uuid,
            'condition' => 'Test Condition',
            'index' => 1
        ];

        $results = app('StoreSCRCheckUpItemConditionService')->execute($dto);

        $this->assertEquals('Check Up Item Condition successfully stored.', $results['message']);

        $this->assertDatabaseHas('scr_md_check_up_item_conditions', [
            'check_up_item_id' => $check_up_item->id,
            'condition' => 'Test Condition',
        ]);
    }
}
