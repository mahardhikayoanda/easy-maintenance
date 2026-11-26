<?php

namespace App\Console\Commands;

use App\Helpers\DateTime;
use App\Libraries\FCM;
use App\Libraries\Pusher;
use App\Libraries\Wablas;
use App\Models\MaintenanceSchedule;
use App\Models\User;
use App\Traits\Identifier;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExecuteMaintenanceScheduleReminder extends Command
{
    use Identifier;
    /**
    * The name and signature of the console command.
    *
    * @var string
    */
    protected $signature = 'command:execute_maintenance_schedule_reminder';

    /**
    * The console command description.
    *
    * @var string
    */
    protected $description = 'Execute Maintenance Schedule Reminder';

    /**
    * Create a new command instance.
    *
    * @return void
    */
    public function __construct()
    {
        parent::__construct();
    }

    /**
    * Execute the console command.
    *
    * @return int
    */
    public function handle()
    {
        try {
            DB::beginTransaction();
            // $now = DateTime::transformToUnixStartTime(now()->timestamp);
            $now = now()->timestamp;
            $maintenance_schedules = MaintenanceSchedule::where('deleted_at',null)
            ->where('status',1)
            ->whereBetween('datetime',[$now,($now+86400)])
            ->get();

            foreach ($maintenance_schedules as $maintenance_schedule) {
                foreach ($maintenance_schedule->technicianWhoInChargeOfMaintenance as $row) {
                    $notification = [
                        "user_id" => $row->technician_id,
                        "source_id" => $maintenance_schedule->maintenance_type_id,
                        "notification_type_id" => $maintenance_schedule->maintenance_type_id,
                        "is_pending" => false,
                        "title" =>  "Maintenance ". (($maintenance_schedule->maintenance_type_id == 1) ? "Terjadwal" : "Komplain") ." Reminder",
                        "text" => "Tanggal " . Carbon::parse($maintenance_schedule->datetime)->addHours(7)->format('d F Y H:i:s') . " WIB, site ".
                         $maintenance_schedule->site->name . " ,asset ". $maintenance_schedule->maintenanceAsset[0]->siteAsset->name
                    ];

                    create_notification($notification);
                    // Pusher::beams(('notification-' . $this->findUuidByUid(User::query(), $row->technician_id)), [
                    //     "title" => $notification['title'],
                    //     "body" => $notification['text']
                    // ]);

                    FCM::execute(
                        $row->technician->uuid,
                        [
                            "title" => $notification['title'],
                            "body" => $notification['text']
                        ],
                        $notification
                    );

                    Wablas::sendWhatsApp([
                        "phone_number" => $row->technician->phone_number,
                        "message" => $notification['title'] ."\n".$notification['text']
                    ]);
                }

                foreach ($maintenance_schedule->site->managerIsInChargeOfSite as $row) {
                    $notification = [
                        "user_id" => $row->manager_id,
                        "source_id" => $maintenance_schedule->maintenance_type_id,
                        "notification_type_id" => $maintenance_schedule->maintenance_type_id,
                        "is_pending" => false,
                        "title" => "Maintenance ". (($maintenance_schedule->maintenance_type_id == 1) ? "Terjadwal" : "Komplain") ." Reminder",
                        "text" => "Tanggal " . Carbon::parse($maintenance_schedule->datetime)->addHours(7)->format('d F Y H:i:s') . " WIB, site ".
                         $maintenance_schedule->site->name . " ,asset ". $maintenance_schedule->maintenanceAsset[0]->siteAsset->name
                    ];

                    create_notification($notification);
                    // Pusher::beams(('notification-' . $this->findUuidByUid(User::query(), $row->manager_id)), [
                    //     "title" => $notification['title'],
                    //     "body" => $notification['text']
                    // ]);

                    FCM::execute(
                        $row->manager->uuid,
                        [
                            "title" => $notification['title'],
                            "body" => $notification['text']
                        ],
                        $notification
                    );

                    Wablas::sendWhatsApp([
                        "phone_number" => $row->manager->phone_number,
                        "message" => $notification['title'] ."\n".$notification['text']
                    ]);
                }
            }

            Wablas::sendWhatsApp([
                "phone_number" => '085659282624',
                "message" => 'Execute Maintenance Schedule Reminder Success'
            ]);
            DB::commit();
            return 0;

        } catch (\Exception $ex) {
            DB::rollback();
            Wablas::sendWhatsApp([
                "phone_number" => '085659282624',
                "message" => 'Caught exception: "' . $ex->getMessage() . '" on line ' . $ex->getLine() . ' of ' . $ex->getFile()
            ]);
        }

    }
}
