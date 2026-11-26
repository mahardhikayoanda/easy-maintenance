<?php

namespace Tests\Unit\Security\Site\SiteSecurity;

use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class UpdateSiteSecurityServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_store()
    {
        $security = User::factory()->create();
        $site = Site::factory()->create();

        $dto = [
            'security_uuid' => $security->uuid,
            'site_uuid' => $site->uuid,
        ];

        app('UpdateSiteSecurityService')->execute($dto);

        $this->assertDatabaseHas('scr_st_site_securities', [
            'site_id' => $site->id,
            'security_id' => $security->id,
            'is_receive_whatsapp_notifications' => 1,
        ]);
    }
}
