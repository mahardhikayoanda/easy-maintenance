<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\AreaHousekeepingArea;
use App\Models\AreaSecurityArea;
use App\Models\Security\MasterData\Area as SCRArea;
use App\Models\Housekeeping\MasterData\Area as HSKArea;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConnectAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eng_area = Area::where('deleted_at', null)->get();
        $scr_area = SCRArea::where('deleted_at', null)->get();
        $hsk_area = HSKArea::where('deleted_at', null)->get();


        foreach ($scr_area as $item){
            AreaSecurityArea::create([
                'security_area_id' => $item->id,
                'area_id' => $eng_area->random()->id
            ]);
        }

        foreach ($hsk_area as $item){
            AreaHousekeepingArea::create([
                'housekeeping_area_id' => $item->id,
                'area_id' => $eng_area->random()->id
            ]);
        }

    }
}
