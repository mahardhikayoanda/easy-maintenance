<?php

namespace App\Console\Commands;

use App\Libraries\Wablas;
use App\Models\FileStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DeleteNotUsedFile extends Command
{
    /**
    * The name and signature of the console command.
    *
    * @var string
    */
    protected $signature = 'files:delete_not_used';

    /**
    * The console command description.
    *
    * @var string
    */
    protected $description = 'Delete file with is_used equal to false every midnight';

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

        DB::beginTransaction();
        try {
            $images = FileStorage::where('is_used', false)->get();
            $total_images = count($images);
            foreach ($images as $idx => $image) {
                $img = FileStorage::findOrFail($image->id);
                if(Storage::disk('public')->delete($img->location.'/'.$img->name.'.'.$img->extension)) {
                    $img->is_active = false;
                    $img->deleted_at = now()->timestamp;
                    $img->save();
                }
            }

            DB::commit();
            Wablas::sendWhatsApp([
                'phone_number' => '085659282624',
                'message' => 'maxima - '.  $total_images . ' not used image successfully deleted',
                'wablas_token' => env('WABLAS_TOKEN'),
                'wablas_server' => env('WABLAS_SERVER'),
            ]);
        } catch (\Exception $ex) {
            DB::rollBack();
            Wablas::sendWhatsApp([
                'phone_number' => '085659282624',
                'message' => 'maxima - '. $ex->getMessage(),
                'wablas_token' => env('WABLAS_TOKEN'),
                'wablas_server' => env('WABLAS_SERVER'),
            ]);
        }
    }
}
