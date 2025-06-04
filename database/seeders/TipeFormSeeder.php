<?php

namespace Database\Seeders;

use App\Models\TipeForm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipeFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TipeForm::truncate();
        TipeForm::insert([
            ['nama'=> 'Pedoman'],
            ['nama'=> 'Peraturan'],
            ['nama'=> 'SOP'],
            ['nama'=> 'Template'],
        ]);
    }
}
