<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DistrictSeeder extends Seeder
{
    public function run()
    {
        $districts = json_decode(file_get_contents(storage_path('app/data.json')), true)['districts'] ?? [];
        if (!empty($districts)) {
            DB::table('districts')->insert($districts);
        }
    }
}
