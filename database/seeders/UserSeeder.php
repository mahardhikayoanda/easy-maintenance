<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use App\Helpers\Generate;
use App\Models\RolePermission;
use App\Models\UserRole;

class UserSeeder extends Seeder
{
    /**
    * Run the database seeds.
    *
    * @return void
    */
    public function run()
    {
        $data = [
            [
                "e9f8b12a-b33a-11ed-be54-8c164564514e",
                "Gangsar Priyadi",
                "gangsar@maxima-rei.id",
                "6281217082288",
                "Maxima Rei",
                "3",
                "Director Operation",
                "DVYr27"
            ],
            [
                "ea02a040-b33a-11ed-bdb1-8c164564514e",
                "Masyhudi",
                "masyhudi@maxima-rei.id",
                "6287880379764",
                "Maxima Rei",
                "3",
                "Technical Manager",
                "4FPkIL"
            ],
            [
                "ea0bd5ac-b33a-11ed-a81b-8c164564514e",
                "Andi",
                "marketing@maxima-rei.id",
                "6282243917676",
                "Maxima Rei",
                "4",
                "Admin",
                "X3OTvq"
            ],
            [
                "ea1733ac-b33a-11ed-99ec-8c164564514e",
                "Richard Tubagus",
                "maximareico@gmail.com",
                "6285921299262",
                "Maxima Rei",
                "4",
                "Advisor",
                "at6N37"
            ],
            [
                "ea2179d4-b33a-11ed-80a9-8c164564514e",
                "Jim T",
                "jim_t@alcormice.com",
                "62816962542",
                "Tamam Wahana",
                "5",
                "Director Operation",
                "46UB1w"
            ],
            [
                "ea2b0c74-b33a-11ed-918b-8c164564514e",
                "Tjandra ",
                "tjandra@alcormice.com",
                "6281383848789",
                "Tamam Wahana",
                "5",
                "GM Operation",
                "tmnpr9"
            ],
            [
                "ea34de2a-b33a-11ed-96c9-8c164564514e",
                "Yanti",
                "yanti@alcormice.com",
                "62817130598",
                "Tamam Wahana",
                "4",
                "Building Manager",
                "P0RuSG"
            ],
            [
                "ea3f572e-b33a-11ed-affa-8c164564514e",
                "Agus Suhadarma",
                "agus@alcormice.com",
                "628569859660",
                "Tamam Wahana",
                "3",
                "Manager Engineering",
                "tPJGtr"
            ],
            [
                "ea48f9dc-b33a-11ed-958e-8c164564514e",
                "Budi Suwido",
                "budi.suwido@kempinski.com",
                "6287731022881",
                "Grand Indonesia",
                "3",
                "Director Engineering",
                "RfLVn8"
            ],
            [
                "ea5297f8-b33a-11ed-877f-8c164564514e",
                "Edy Setiawan",
                "edy.setiawan@kempinski.com",
                "628568527740",
                "Grand Indonesia",
                "3",
                "AssistanT Director Engineering",
                "Xb5i7G"
            ],
            [
                "ea5c6cb0-b33a-11ed-98d8-8c164564514e",
                "Soleman",
                "soleman@a.a",
                "628174876676",
                "Grand Indonesia",
                "4",
                "Manager Engineering",
                "m4sRWN"
            ],
        ];

        $count = 1;
        foreach ($data as $index => $row) {
            User::insert([
                'uuid' => $row[0],
                'name' => $row[1],
                'email' => $row[2],
                'phone_number' => $row[3],
                'position' => $row[6],
                'password' => bcrypt($row[7]),
                'created_at' => now()->timestamp,
            ]);

            UserRole::insert([
                'user_id' => $count,
                'role_id' => $row[5],
            ]);

            $count++;

        }

        $data = [
            [
                "ea662eb2-b33a-11ed-9641-8c164564514e",
                "-",
                "Heri N",
                "-",
                "-",
                "-",
                "Teknisi",
                "TW-3"
            ],
            [
                "ea7027b4-b33a-11ed-959c-8c164564514e",
                "-",
                "Dewa",
                "-",
                "-",
                "-",
                "Teknisi",
                "TW-3"
            ],
            [
                "ea79c44a-b33a-11ed-80f3-8c164564514e",
                "-",
                "Tri Nurjayanta",
                "-",
                "-",
                "-",
                "Teknisi",
                "TW-3"
            ],
            [
                "ea838b9c-b33a-11ed-b4a7-8c164564514e",
                "-",
                "Beben Maulana",
                "-",
                "-",
                "-",
                "Teknisi",
                "TW-3"
            ],
            [
                "ea8ce57a-b33a-11ed-af48-8c164564514e",
                "-",
                "Adrian",
                "-",
                "-",
                "-",
                "Teknisi",
                "TW-3"
            ],
            [
                "ea979bb4-b33a-11ed-93d3-8c164564514e",
                "-",
                "Heri N",
                "-",
                "-",
                "-",
                "Teknisi",
                "TW-2"
            ],
            [
                "eaa0962e-b33a-11ed-be3a-8c164564514e",
                "-",
                "Dewa",
                "-",
                "-",
                "-",
                "Teknisi",
                "TW-2"
            ],
            [
                "eaa974b0-b33a-11ed-a9a5-8c164564514e",
                "-",
                "Tri Nurjayanta",
                "-",
                "0851-5672-0133",
                "-",
                "Teknisi",
                "TW-2"
            ],
            [
                "eab281a4-b33a-11ed-8498-8c164564514e",
                "-",
                "Beben Maulana",
                "-",
                "0857-1209-3731",
                "-",
                "Teknisi",
                "TW-2"
            ],
            [
                "eabdc6fe-b33a-11ed-936c-8c164564514e",
                "-",
                "Adrian",
                "-",
                "-",
                "-",
                "Teknisi",
                "TW-2"
            ],
            [
                "eac837c4-b33a-11ed-b156-8c164564514e",
                "-",
                "Heri N",
                "-",
                "0812-7197-1788",
                "-",
                "Teknisi",
                "TW-1"
            ],
            [
                "ead22dce-b33a-11ed-999b-8c164564514e",
                "-",
                "Dewa",
                "-",
                "0822-4336-3785",
                "-",
                "Teknisi",
                "TW-1"
            ],
            [
                "eadb38f6-b33a-11ed-9c2c-8c164564514e",
                "-",
                "Tri Nurjayanta",
                "-",
                "0899-552-8560",
                "-",
                "Teknisi",
                "TW-1"
            ],
            [
                "eae3f6b2-b33a-11ed-b9d5-8c164564514e",
                "-",
                "Beben Maulana",
                "-",
                "-",
                "-",
                "Teknisi",
                "TW-1"
            ],
            [
                "eaed25ca-b33a-11ed-a1f0-8c164564514e",
                "-",
                "Adrian",
                "-",
                "-",
                "-",
                "Teknisi",
                "TW-1"
            ],
            [
                "eaf71418-b33a-11ed-a3a2-8c164564514e",
                "-",
                "Suminto",
                "-",
                "0852-72984-9010",
                "-",
                "Teknisi",
                "GI-1"
            ],
            [
                "eb013146-b33a-11ed-ae26-8c164564514e",
                "-",
                "Agus Malik",
                "-",
                "08577-7488-604",
                "-",
                "Teknisi",
                "GI-1"
            ],
            [
                "eb0b2e3a-b33a-11ed-8290-8c164564514e",
                "-",
                "Gos Aris",
                "-",
                "0813-1964-3172",
                "-",
                "Teknisi",
                "GI-1"
            ],
            [
                "eb1591f4-b33a-11ed-a1bd-8c164564514e",
                "-",
                "Heri Setiawan",
                "-",
                "0858-0285-1161",
                "-",
                "Teknisi",
                "GI-1"
            ],
            [
                "eb1ef974-b33a-11ed-966d-8c164564514e",
                "-",
                "Miftahudin",
                "-",
                "0857-15600-790",
                "-",
                "Teknisi",
                "GI-1"
            ],
            [
                "eb27c96e-b33a-11ed-967a-8c164564514e",
                "-",
                "Reza Annasrulloh",
                "-",
                "0895-3342-79348",
                "-",
                "Teknisi",
                "GI-1"
            ],
        ];

        foreach ($data as $index => $row) {
            $idx = $index + 1;
            User::insert([
                'uuid' => $row[0],
                'name' => $row[2],
                'email' => "teknisi-$idx@maxima-rei.id",
                'phone_number' => $row[4],
                'position' => $row[5],
                'password' => bcrypt('123456'),
                'created_at' => now()->timestamp,
            ]);

            UserRole::insert([
                'user_id' => $count,
                'role_id' => 2,
            ]);

            $count++;

        }

        User::insert([
            'uuid' => '81ebfaea-266c-4591-8bf2-99fae0abf729',
            'name' => "developer",
            'email' => "developer@wangun.co",
            'phone_number' => "08112101514",
            'position' => "developer",
            'password' => bcrypt('password'),
            'created_at' => now()->timestamp,
        ]);

        UserRole::insert([
            'user_id' => $count,
            'role_id' => 1,
        ]);
    }
}
