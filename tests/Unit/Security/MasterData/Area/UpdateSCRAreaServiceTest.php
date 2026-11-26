<?php

namespace Tests\Unit\Security\MasterData\Area;

use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class UpdateSCRAreaServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_update(): void
    {
        $area_location = AreaLocation::factory()->create();
        $area = Area::factory()->create();

        $dto = [
            'area_uuid' => $area->uuid,
            'area_location_uuid' => $area_location->uuid,
            'name' => 'Test Area',
            'code' => 'TA',
            'description' => 'Test Area Description',
            'version' => $area->version,
        ];

        $results = app('UpdateSCRAreaService')->execute($dto);

        $this->assertInstanceOf(Area::class, $results['data']);
        $this->assertEquals('Area successfully updated.', $results['message']);

        $this->assertDatabaseHas('scr_md_areas', [
            'uuid' => $results['data']->uuid,
            'name' => 'Test Area',
            'code' => 'TA',
            'description' => 'Test Area Description',
            'version' => 1,
        ]);
    }
}
