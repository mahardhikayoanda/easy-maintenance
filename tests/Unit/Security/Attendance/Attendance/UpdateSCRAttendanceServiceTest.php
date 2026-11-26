<?php

namespace Tests\Unit\Security\Attendance\Attendance;

use App\Enums\Attendance\AttendanceType;
use App\Models\FileStorage;
use App\Models\Security\Attendance\Attendance;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class UpdateSCRAttendanceServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_update(): void
    {
        $old_photo = FileStorage::factory()->create([
            'is_used' => true,
        ]);
        $attendance = Attendance::factory()->create([
            'photo_id' => $old_photo->id,
        ]);

        $security = User::factory()->create();
        $photo = FileStorage::factory()->create([
            'is_used' => false,
        ]);

        $dto = [
            'attendance_uuid' => $attendance->uuid,
            'security_uuid' => $security->uuid,
            'photo_uuid' => $photo->uuid,
            'latitude' => '123',
            'longitude' => '456',
            'type' => AttendanceType::CHECK_IN,
            'remark' => 'Test remark',
            'version' => $attendance->version,
        ];

        $results = app('UpdateSCRAttendanceService')->execute($dto);

        $this->assertInstanceOf(Attendance::class, $results['data']);
        $this->assertEquals('Attendance successfully updated.', $results['message']);

        $this->assertDatabaseHas('scr_atd_attendances', [
            'uuid' => $attendance->uuid,
            'security_id' => $security->id,
            'photo_id' => $photo->id,
            'latitude' => '123',
            'longitude' => '456',
            'type' => AttendanceType::CHECK_IN,
            'remark' => 'Test remark',
            'version' => 1,
        ]);

        $this->assertDatabaseHas('file_storages', [
            'id' => $old_photo->id,
            'is_used' => false,
        ]);
        $this->assertDatabaseHas('file_storages', [
            'id' => $photo->id,
            'is_used' => true,
        ]);
    }
}
