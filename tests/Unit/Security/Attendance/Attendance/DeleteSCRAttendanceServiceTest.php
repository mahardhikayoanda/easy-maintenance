<?php

namespace Tests\Unit\Security\Attendance\Attendance;

use App\Models\Security\Attendance\Attendance;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class DeleteSCRAttendanceServiceTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_success_delete(): void
    {
        $attendance = Attendance::factory()->create();

        $dto = [
            'attendance_uuid' => $attendance->uuid,
            'version' => $attendance->version,
        ];

        $results = app('DeleteSCRAttendanceService')->execute($dto);

        $this->assertEquals('Attendance successfully deleted.', $results['message']);

        $this->assertDatabaseHas('scr_atd_attendances', [
            'uuid' => $attendance->uuid,
            'is_active' => false,
            'deleted_at' => time(),
        ]);
    }
}
