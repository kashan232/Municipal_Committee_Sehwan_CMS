<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = json_decode(file_get_contents(storage_path('app/data.json')), true)['users'] ?? [];
        if (!empty($users)) {
            DB::table('users')->insert($users);
        }
    }
}
