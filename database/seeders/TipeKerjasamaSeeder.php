<?php

namespace Database\Seeders;

use App\Models\TipeKerjasama;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipeKerjasamaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TipeKerjasama::truncate();
        DB::table('tipe_kerjasamas')->insert([
            ['nama'=> 'MOU'],
            ['nama'=> 'PKS'],
            ['nama'=> 'MOA'],
            ['nama'=> 'ADD'],
            ['nama'=> 'Letter of Collaboration'],
            ['nama'=> 'SP3MK'],
            ['nama'=> 'Surat'],
            ['nama'=> 'WO'],
            ['nama'=> 'SPK'],
            ['nama'=> 'SK'],
            ['nama'=> 'NDA'],
            ['nama'=> 'LOU'],
        ]);
    }
}
