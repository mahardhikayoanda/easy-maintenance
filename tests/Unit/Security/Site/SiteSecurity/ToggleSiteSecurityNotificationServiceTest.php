<?php

namespace Tests\Unit\Security\Site\SiteSecurity;

use App\Models\Security\Site\SiteSecurity;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class ToggleSiteSecurityNotificationServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_toggle()
    {
        $site = Site::factory()->create();
        $security = User::factory()->create();
        
        $site_security = SiteSecurity::factory()->create([
            'site_id' => $site->id,
            'security_id' => $security->id,
            'is_receive_whatsapp_notifications' => 1,
        ]);

        $dto = [
            'site_id' => $site_security->site_id,
            'security_id' => $site_security->security_id,
        ];

        app('ToggleSiteSecurityNotificationService')->execute($dto);

        $this->assertDatabaseHas('scr_st_site_securities', [
            'site_id' => $site_security->site_id,
            'security_id' => $site_security->security_id,
            'is_receive_whatsapp_notifications' => 0,
        ]);
    }
}
