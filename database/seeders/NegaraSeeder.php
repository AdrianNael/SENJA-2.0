<?php

namespace Database\Seeders;

use App\Models\Negara;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NegaraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Negara::truncate();
        $heading = true;
        $input_file = fopen("./public/data/negara.csv", "r");
        while (($record = fgetcsv($input_file, 1000, ";")) !== FALSE)
        {
            if (!$heading)
            {
                $negara = array(
                    'id'    => $record['0'],
                    'name'  => $record['1'],
                    'lat'   => $record['2'],
                    'lon'  => $record['3']
                );
                Negara::create($negara);
            }
            $heading = false;
        }
        fclose($input_file);
        DB::statement("select setval('negaras_id_seq',(SELECT MAX(id) FROM negaras))");
    }
}
