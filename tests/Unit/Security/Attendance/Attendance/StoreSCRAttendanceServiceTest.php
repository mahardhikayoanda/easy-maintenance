<?php

namespace Tests\Unit\Security\Attendance\Attendance;

use App\Enums\Attendance\AttendanceType;
use App\Models\FileStorage;
use App\Models\Security\Attendance\Attendance;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class StoreSCRAttendanceServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_store(): void
    {
        $security = User::factory()->create();
        $photo = FileStorage::factory()->create([
            'is_used' => false,
        ]);

        $dto = [
            'security_uuid' => $security->uuid,
            'photo_uuid' => $photo->uuid,
            'latitude' => '123',
            'longitude' => '456',
            'type' => AttendanceType::CHECK_IN,
            'remark' => 'Test remark',
        ];

        $results = app('StoreSCRAttendanceService')->execute($dto);

        $this->assertInstanceOf(Attendance::class, $results['data']);
        $this->assertEquals('Attendance successfully stored.', $results['message']);

        $this->assertDatabaseHas('scr_atd_attendances', [
            'uuid' => $results['data']->uuid,
            'security_id' => $security->id,
            'photo_id' => $photo->id,
            'latitude' => '123',
            'longitude' => '456',
            'type' => AttendanceType::CHECK_IN,
            'remark' => 'Test remark',
            'version' => 0,
        ]);

        $this->assertDatabaseHas('file_storages', [
            'id' => $photo->id,
            'is_used' => true,
        ]);
    }
}
