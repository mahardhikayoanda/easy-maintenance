<?php

namespace App\Jobs\Notification;

use App\Models\HrmsUserRoleInformation;
use App\Libraries\Pusher;
use App\Libraries\Wablas;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class BroadcastBackgroundNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
    * Create a new job instance.
    *
    * @return void
    */
    public $notification,$uuid;

    public function __construct($data)
    {
        $this->notification = $data['notification'];
        $this->uuid = $data['uuid'];
    }

    /**
    * Execute the job.
    *.
    * @return voideb
    */
    public function handle()
    {
        try {
            DB::beginTransaction();
            create_notification($this->notification);
            Pusher::beams(  'notification-' .  $this->uuid   , [
                "title" => $this->notification['title'],
                "body" => $this->notification['text']
            ]);
            DB::commit();
        } catch (\Exception $ex){
            DB::rollBack();
            Wablas::sendWhatsApp([
                'phone_number' => '085659282624',
                'message' => 'Caught exception: "' . $ex->getMessage() . '" on line ' . $ex->getLine() . ' of ' . $ex->getFile()
            ]);
        }

    }
}
