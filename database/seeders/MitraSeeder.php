<?php

namespace Database\Seeders;

use App\Models\Mitra;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MitraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mitra::truncate();
        $heading = true;
        $input_file = fopen("./public/data/mitra.csv", "r");
        while (($record = fgetcsv($input_file, 1000, ";")) !== FALSE)
        {
            if (!$heading)
            {
                $mitra = array(
                    'id'                => $record['0'],
                    'nama'              => $record['1'],
                    'jenis_mitra_id'    => $record['2'],
                );
                Mitra::create($mitra);
            }
            $heading = false;
        }
        fclose($input_file);
        DB::statement("select setval('mitras_id_seq',(SELECT MAX(id) FROM mitras))");
    }
}
