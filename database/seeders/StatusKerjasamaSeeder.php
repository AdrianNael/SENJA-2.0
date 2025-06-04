<?php

namespace Database\Seeders;

use App\Models\StatusKerjasama;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class StatusKerjasamaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StatusKerjasama::truncate();
        DB::table('status_kerjasamas')->insert([
            ['nama'=> 'Aktif'], 
            ['nama'=> 'Dalam Perpanjangan'],
            ['nama'=> 'Kadaluarsa'],
            ['nama'=> 'Tidak Aktif'],
        ]);
    }
}
