<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TehsilSeeder extends Seeder
{
    public function run()
    {
        $tehsils = json_decode(file_get_contents(storage_path('app/data.json')), true)['tehsils'] ?? [];
        if (!empty($tehsils)) {
            // Because tehsils can have many rows, we can insert them in chunks to be safe, but usually ~60 is fine for a single insert.
            DB::table('tehsils')->insert($tehsils);
        }
    }
}
