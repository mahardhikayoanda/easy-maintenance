<?php

namespace Tests\Unit\Security\MasterData\CheckUpItem;

use App\Enums\MasterData\CheckUpItemStatus;
use App\Models\Security\MasterData\CheckUpItem;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class CreateSCRCheckUpItemServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_create(): void
    {
        $dto = [
            'title' => 'Blood Test',
            'code' => 'BT001',
            'description' => 'A comprehensive blood test.',
            'status' => CheckUpItemStatus::ACTIVE,
            'check_up_item_conditions' => [
                ['condition' => 'Fasting required'],
                ['condition' => 'No alcohol 24 hours prior']
            ]
        ];

        $results = app('CreateSCRCheckUpItemService')->execute($dto);

        $this->assertInstanceOf(CheckUpItem::class, $results['data']);
        $this->assertEquals('Check Up Item successfully created.', $results['message']);

        $this->assertDatabaseHas('scr_md_check_up_items', [
            'title' => 'Blood Test',
            'code' => 'BT001',
            'description' => 'A comprehensive blood test.',
            'status' => CheckUpItemStatus::ACTIVE,
        ]);
        
        $this->assertDatabaseCount('scr_md_check_up_item_conditions', 2);
        $this->assertDatabaseHas('scr_md_check_up_item_conditions', [
            'check_up_item_id' => $results['data']->id,
            'condition' => 'Fasting required'
        ]);
        $this->assertDatabaseHas('scr_md_check_up_item_conditions', [
            'check_up_item_id' => $results['data']->id,
            'condition' => 'No alcohol 24 hours prior'
        ]);
    }
}
