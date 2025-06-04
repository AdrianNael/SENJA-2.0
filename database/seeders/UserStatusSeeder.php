<?php

namespace Database\Seeders;

use App\Models\StatusUser;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StatusUser::truncate();
        DB::table('status_users')->insert([
            ['nama'=>'Aktif'],
            ['nama'=>'Non-Aktif'],
        ]);
    }
}
