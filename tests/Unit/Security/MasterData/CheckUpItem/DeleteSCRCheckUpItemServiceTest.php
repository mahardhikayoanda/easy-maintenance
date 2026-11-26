<?php

namespace Tests\Unit\Security\MasterData\CheckUpItem;

use App\Models\Security\MasterData\CheckUpItem;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class DeleteSCRCheckUpItemServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_delete()
    {
        $check_up_item = CheckUpItem::factory()->create();

        $dto = [
            'check_up_item_uuid' => $check_up_item->uuid,
            'version' => $check_up_item->version,
        ];

        $results = app('DeleteSCRCheckUpItemService')->execute($dto);

        $this->assertEquals('Check Up Item successfully deleted.', $results['message']);

        $this->assertDatabaseHas('scr_md_check_up_items', [
            'uuid' => $check_up_item->uuid,
            'is_active' => false,
            'deleted_at' => time()
        ]);
    }
}
