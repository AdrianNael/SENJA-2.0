<?php

namespace Database\Seeders;

use App\Models\JenisMitra;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisMitraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        JenisMitra::truncate();
        DB::table('jenis_mitras')->insert([
            ['nama'=> 'Akademi', "status_aktif"=> true],
            ['nama'=> 'Industri', "status_aktif"=> true],
            ['nama'=> 'NGO', "status_aktif"=> true],
            ['nama'=> 'Pemerintahan', "status_aktif"=> true],
            ['nama'=> 'Organization', "status_aktif"=> true],
            ['nama'=> 'Embassy', "status_aktif"=> true],
            ["nama"=> "University", "status_aktif"=> true],
            ["nama"=> "Non-Mitra", "status_aktif"=> true],
        ]);
    }
}
