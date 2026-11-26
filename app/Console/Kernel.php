<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\ExecuteMaintenanceReminder::class,
        Commands\ExecuteMaintenanceScheduleReminder::class,
        Commands\GenerateAttendanceSchedule::class,
        Commands\DeleteNotUsedFile::class,
    ];
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {

        // $schedule->command('files:delete_not_used')->daily('17:00')->withoutOverlapping();
        $schedule->command('command:execute_maintenance_reminder')->dailyAt('23:00')->withoutOverlapping();
        $schedule->command('command:execute_maintenance_schedule_reminder')->dailyAt('23:00')->withoutOverlapping();
        $schedule->command('command:generate_attendance_schedule')->hourly()->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
