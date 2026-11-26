<?php

namespace Tests\Unit\Security\MasterData\AreaLocation;

use App\Models\Security\MasterData\AreaLocation;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class DeleteSCRAreaLocationServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_delete(): void
    {
        $area_location = AreaLocation::factory()->create();

        $dto = [
            'area_location_uuid' => $area_location->uuid,
            'version' => $area_location->version,
        ];

        $results = app('DeleteSCRAreaLocationService')->execute($dto);

        $this->assertEquals('Area Location successfully deleted.', $results['message']);

        $this->assertDatabaseHas('scr_md_area_locations', [
            'uuid' => $area_location->uuid,
            'is_active' => false,
            'deleted_at' => time(),
        ]);
    }
}
