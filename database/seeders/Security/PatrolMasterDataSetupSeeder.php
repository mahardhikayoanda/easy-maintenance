<?php

namespace Database\Seeders\Security;

use App\Helpers\Generate;
use App\Models\Security\MasterData\AreaLocation as SecurityAreaLocation;
use App\Models\Security\MasterData\Area as SecurityArea;
use App\Models\Security\MasterData\CheckUpItem;
use App\Models\Site;
use Illuminate\Database\Seeder;

class PatrolMasterDataSetupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // area, area locations
        $location_data = [
            "area_locations" => [
                [ "Lantai 1", "LT1", 
                    [
                        "Ruangan Meeting", "Laboratorium R&D", "Kantor Manajer", "Klinik Rawat Jalan",
                    ]
                ],
                [ "Lantai 2", "LT2", 
                    [
                        "Ruangan Diskusi", "Studio Kreatif", "Ruangan Konferensi"
                    ]
                ],
                [ "Lantai 3", "LT3",
                    [
                        "Ruangan Latihan",
                    ]
                ]
            ]
        ];

        foreach ($location_data['area_locations'] as $area_loc ){
            $security_area_location = SecurityAreaLocation::create([
                'uuid' => Generate::uuid(),
                'site_id' => 8,
                'name' => $area_loc[0],
                'code' => $area_loc[1]
            ]);

            foreach ($area_loc[2] as $area) {
                SecurityArea::create([
                    'uuid' => Generate::uuid(),
                    'area_location_id' => $security_area_location->id,
                    'name' => $area,
                    'code' => Generate::toSnakeCase($area)
                ]);
            }
        }

        // check up items and conditions
        $check_up_items = [
            "Apakah lampu sudah dimatikan?",
            "Apakah semua dokumen sudah siap?",
            "Apakah Anda sudah memeriksa email?",
            "Apakah laporan sudah dikirim?",
            "Apakah tim sudah briefing?",
            "Apakah semua peralatan sudah siap?",
            "Apakah Anda sudah menyiapkan presentasi?",
            "Apakah agenda rapat sudah ditentukan?",
        ];

        foreach ($check_up_items as $index => $item){
            app('CreateSCRCheckUpItemService')->execute([
                'title' => $item,
                'code' => 'CUI'.$index,
                'status' => 'active',
                'check_up_item_conditions' => [
                    ['condition' => 'Ya'],
                    ['condition' => 'Tidak'],
                ]
            ], true);
        }

        $areas = SecurityArea::where('deleted_at', null)->get();
        $check_up_items = CheckUpItem::where('deleted_at', null)->pluck('uuid')->toArray();
        $site_8 = Site::find(8);
        foreach ($areas as $index => $item){
            app('CreateSCRCheckUpTemplateService')->execute([
                'site_uuid' => $site_8->uuid,
                'area_location_uuid' => $item->areaLocation->uuid,
                'area_uuid' => $item->uuid,
                'name' => 'template_'.$item->name,
                'code' => 'TMP'.$index,
                'status' => 'active',
                'check_up_items' => $check_up_items
            ], true);
        }
        
    }
}
