<?php

namespace Tests\Unit\Security\MasterData\CheckUpItem;

use App\Enums\MasterData\CheckUpItemStatus;
use App\Models\Security\MasterData\CheckUpItem;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class StoreSCRCheckUpItemServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_stored()
    {
        $dto = [
            'title' => 'Test title',
            'code' => 'Test code',
            'description' => 'Test description',
            'status' => CheckUpItemStatus::ACTIVE,
        ];

        $results = app('StoreSCRCheckUpItemService')->execute($dto);

        $this->assertInstanceOf(CheckUpItem::class, $results['data']);
        $this->assertEquals('Check Up Item successfully stored.', $results['message']);

        $this->assertDatabaseHas('scr_md_check_up_items', [
            'uuid' => $results['data']->uuid,
            'title' => 'Test title',
            'code' => 'Test code',
            'description' => 'Test description',
            'status' => CheckUpItemStatus::ACTIVE,
            'version' => 0,
        ]);
    }
}
