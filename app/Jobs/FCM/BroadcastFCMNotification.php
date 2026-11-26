<?php

namespace App\Jobs\FCM;

use App\Libraries\FCM;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BroadcastFCMNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     *.
     * @return voideb
     */
    public function handle() {
        try {
            if (isset($this->data['other_config']) and count($this->data['other_config']) > 0){
                create_notification($this->data['other_config']);
            }
            FCM::execute(
                $this->data['topic'],
                $this->data['data'],
                // $this->data['other_config'] ?? []
                []
            );
        }catch(\Exception $ex) {
            throw $ex;
        }
    }
}
