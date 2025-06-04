<?php

namespace Database\Seeders;

use App\Models\Kerjasama;
use App\Models\LingkupKerja;
use App\Models\Mitra;
use App\Models\Negara;
use App\Models\StatusKerjasama;
use App\Models\TipeKerjasama;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KerjasamaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kerjasama::truncate();
        $heading = true;
        $input_file = fopen("./public/data/data_kerjasama.csv", "r");
        while (($record = fgetcsv($input_file, 1000, ";",'"',"")) !== FALSE)
        {
            $noDokumen      = $record[7];
            $mitra          = Mitra::where("nama", $record[4])->pluck("id");
            $cekKerjasama   = Kerjasama::where("nomor_dokumen",$noDokumen)->first();

            if(!$heading){
                // if (!$mitra) {
                //     dd($record[4]);
                // }
                if($cekKerjasama == null){
                    $lingkup         = LingkupKerja::where("nama",$record[1])->value("id");
                    $negara          = Negara::where("name", $record[5])->value("id");
                    $tipeKerjasama   = TipeKerjasama::where("nama", $record[6])->value("id");
                    $statusKerjasama = StatusKerjasama ::where("nama", $record[11])->value("id");
                    $judul           = $record[8];
                    $tanggalMulai    = $record[9];
                    $tanggalBerakhir = $record[10];

                    if(!$tipeKerjasama){
                        dump($judul);
                        dump($record[6]);
                    }

                    $kerjasama = array(
                        "nomor_dokumen"         => $noDokumen,
                        'lingkup_kerja_id'      => $lingkup,
                        'judul_dokumen'         => $judul,
                        // 'nilai_kontrak'         => $record['3'],
                        'tipe_kerjasama_id'     => $tipeKerjasama,
                        'lingkup_kerja_id'      => $lingkup,
                        'status_kerjasama_id'   => $statusKerjasama,
                        'negara_id'             => $negara,
                        // 'mitra_id'              => $record['8'],
                        'status_dokumen_id'     => 6,
                        'tgl_mulai'             => $tanggalMulai,
                        'tgl_selesai'           => $tanggalBerakhir,
                    );

                    $kerjasama = Kerjasama::create($kerjasama);

                    $kerjasama->mitra()->attach($mitra);

                    // narahubung sementara
                    // $kerjasama->employee()->attach(328);
                }
                else {
                    $check = false;
                    foreach($cekKerjasama->mitra as $item){
                        if ($item == $mitra) {
                            $check = true;
                            break;
                        }
                    }
                    if ($check) {
                        $cekKerjasama->mitra()->attach($mitra);
                    }
                }
            }

            $heading = false;
        }
        fclose($input_file);
        DB::statement("select setval('kerjasamas_id_seq',(SELECT MAX(id) FROM kerjasamas))");
    }
}
