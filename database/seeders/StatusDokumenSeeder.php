<?php

namespace Database\Seeders;

use App\Models\StatusDokumen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusDokumenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StatusDokumen::truncate();
        DB::table('status_dokumens')->insert([
            ['nama'=> 'Requested'],
            ['nama'=> 'Review Kerma'],
            ['nama'=> 'Review Legal'],
            ['nama'=> 'Review Mitra'],
            ['nama'=> 'Finalisasi'],
            ['nama'=> 'Completed'],
        ]);
    }
}
