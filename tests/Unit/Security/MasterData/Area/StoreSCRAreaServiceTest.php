<?php

namespace Tests\Unit\Security\MasterData\Area;

use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class StoreSCRAreaServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_store(): void
    {
        $area_location = AreaLocation::factory()->create();

        $dto = [
            'area_location_uuid' => $area_location->uuid,
            'name' => 'Test Area',
            'code' => 'TA',
            'description' => 'Test Area Description'
        ];

        $results = app('StoreSCRAreaService')->execute($dto);

        $this->assertInstanceOf(Area::class, $results['data']);
        $this->assertEquals('Area successfully stored.', $results['message']);

        $this->assertDatabaseHas('scr_md_areas', [
            'uuid' => $results['data']->uuid,
            'name' => 'Test Area',
            'code' => 'TA',
            'description' => 'Test Area Description',
            'version' => 0,
        ]);
    }
}
