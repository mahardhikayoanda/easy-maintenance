<?php

namespace Tests\Unit\Security\MasterData\Area;

use App\Models\Security\MasterData\Area;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class DeleteSCRAreaServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_delete(): void
    {
        $area = Area::factory()->create();

        $dto = [
            'area_uuid' => $area->uuid,
            'version' => $area->version,
        ];

        $results = app('DeleteSCRAreaService')->execute($dto);

        $this->assertEquals('Area successfully deleted.', $results['message']);

        $this->assertDatabaseHas('scr_md_areas', [
            'uuid' => $area->uuid,
            'is_active' => false,
            'deleted_at' => time(),
        ]);
    }
}
