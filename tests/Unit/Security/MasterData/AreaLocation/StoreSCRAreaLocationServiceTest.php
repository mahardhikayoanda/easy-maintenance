<?php

namespace Tests\Unit\Security\MasterData\AreaLocation;

use App\Models\Site;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class StoreSCRAreaLocationServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_store(): void
    {
        $site = Site::factory()->create();

        $dto = [
            'site_uuid' => $site->uuid,
            'name' => 'Test Area Location',
            'code' => 'test_area_location',
            'description' => 'Test Area Location Description',
        ];

        $results = app('StoreSCRAreaLocationService')->execute($dto);

        $this->assertEquals('Area Location successfully stored.', $results['message']);

        $this->assertDatabaseHas('scr_md_area_locations', [
            'uuid' => $results['data']->uuid,
            'name' => 'Test Area Location',
            'code' => 'test_area_location',
            'description' => 'Test Area Location Description',
        ]);
    }
}
