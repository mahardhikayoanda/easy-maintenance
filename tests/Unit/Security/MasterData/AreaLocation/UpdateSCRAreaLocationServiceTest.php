<?php

namespace Tests\Unit\Security\MasterData\AreaLocation;

use App\Models\Security\MasterData\AreaLocation;
use App\Models\Site;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class UpdateSCRAreaLocationServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_update(): void
    {
        $site = Site::factory()->create();
        $area_location = AreaLocation::factory()->create();

        $dto = [
            'area_location_uuid' => $area_location->uuid,
            'site_uuid' => $site->uuid,
            'name' => 'Test Area Location',
            'code' => 'test_area_location',
            'description' => 'Test Area Location Description',
            'version' => $area_location->version,
        ];

        $results = app('UpdateSCRAreaLocationService')->execute($dto);

        $this->assertEquals('Area Location successfully updated.', $results['message']);

        $this->assertDatabaseHas('scr_md_area_locations', [
            'uuid' => $results['data']->uuid,
            'name' => 'Test Area Location',
            'code' => 'test_area_location',
            'description' => 'Test Area Location Description',
            'version' => 1,
        ]);
    }
}
