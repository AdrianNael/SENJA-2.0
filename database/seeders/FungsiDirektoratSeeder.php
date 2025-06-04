<?php

namespace Database\Seeders;

use App\Models\FungsiDirektorat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FungsiDirektoratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FungsiDirektorat::truncate();
        $heading = true;
        $input_file = fopen("./public/data/fungsi_direktorat.csv", "r");
        while (($record = fgetcsv($input_file, 1000, ",")) !== FALSE)
        {
            if (!$heading)
            {
                $fungsi = array(
                    'id'                => $record['0'],
                    'nama'              => $record['1'],
                );
                FungsiDirektorat::create($fungsi);
            }
            $heading = false;
        }
        fclose($input_file);
        DB::statement("select setval('fungsi_direktorats_id_seq',(SELECT MAX(id) FROM fungsi_direktorats))");
    }
}
