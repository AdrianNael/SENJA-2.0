<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\FungsiDirektorat;
use App\Models\JenisMitra;
use App\Models\Kerjasama;
use App\Models\KerjasamaFile;
use App\Models\Laporan;
use App\Models\LingkupKerja;
use App\Models\Mitra;
use App\Models\Negara;
use App\Models\StatusDokumen;
use App\Models\StatusKerjasama;
use App\Models\TipeKerjasama;
use App\Notifications\MailNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\HttpFoundation\Response as HttpFoundationResponse;
use ZipArchive;

class KerjasamaController extends Controller
{
    public function index()
    {
        $title = 'SENJA - Daftar Kerja Sama';

        $statusCompletedId = StatusDokumen::where("nama", "Completed")->value('id');

        $kerjasamas = Kerjasama::with([
            'mitra.jenisMitra',
            'lingkupKerja',
            'negara',
            'tipeKerjasama',
            'statusKerjasama'
        ])
            ->where("status_dokumen_id", $statusCompletedId)
            ->orderBy("id", "DESC")
            ->limit(100)
            ->get();

        if (session("role") == "admin" || !session("role")) {
            return view("admin.kerjasama.daftarKerjasama", compact('kerjasamas', 'title'));
        } else if (session("role") == "user") {
            return view("user.daftarKerjasama", compact('kerjasamas', 'title'));
        }
    }



    public function create()
    {
        $title      = 'SENJA - Create Kerjasama';
        $tipes      = TipeKerjasama::all();
        $statuss    = StatusKerjasama::all();
        $lingkups   = LingkupKerja::all();
        $negaras    = Negara::orderBy("name")->get();
        $jenisMitra   = JenisMitra::all();
        $mitras     = Mitra::whereIn("jenis_mitra_id", JenisMitra::where("status_aktif", true)
            ->pluck("id"))
            ->orderBy("nama")
            ->get();
        $data_kerjasama = Kerjasama::where("status_dokumen_id", (StatusDokumen::where("nama", "Completed")->pluck('id')))
            ->select("id", "judul_dokumen")
            ->get();

        if (session("role") == "admin" || !session("role")) {
            return view("admin.kerjasama.createKerjasamaAdmin", compact('tipes', 'statuss', 'lingkups', 'negaras', 'mitras', 'title', "data_kerjasama", "jenisMitra"));
        } else if (session("role") == "user") {
            return view("user.createKerjasama", compact('tipes', 'statuss', 'lingkups', 'negaras', 'mitras', 'title', "data_kerjasama", "jenisMitra"));
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validate form
        $request->validate([
            'file'              => 'required',
            "file.*"            => "mimes:pdf,doc,docx",
            'tipe'              => 'required',
            'lingkup'           => 'required',
            'nilai_kontrak'     => 'gte:0|nullable',
            'negara'            => 'required',
            'judul'             => 'required',
            'mitra'             => 'required',
            'other_mitra'       => 'nullable|string|max:255',
            'jenis_mitra_baru'  => 'nullable',
        ], [
            'file.required'             => 'File dokumen diperlukan (min. 1)',
            'file.*.mimes'              => 'Hanya menerima : pdf, doc, docx',
            'tipe.required'             => 'Tipe kerjasama diperlukan',
            'lingkup.required'          => 'Lingkup Kerja diperlukan',
            'nilai_kontrak.gte'         => 'Nilai Kontrak tidak boleh kurang dari 0',
            'negara.required'           => 'Negara diperlukan',
            'judul.required'            => 'Judul Dokumen diperlukan',
            'mitra.required'            => 'Calon Mitra diperlukan',
        ]);

        //create Kerjasama
        $kerjasama = Kerjasama::create([
            'judul_dokumen'         => $request->judul,
            'tipe_kerjasama_id'     => $request->tipe,
            "status_dokumen_id"     => 1,
            'lingkup_kerja_id'      => $request->lingkup,
            'nilai_kontrak'         => $request->nilai_kontrak,
            'negara_id'             => $request->negara,
            "parent_id"             => $request->relasi_dokumen,
        ]);

        // ============ Tambah Mitra Baru jika pilih "Others" ============
        $mitras = $request->mitra;

        if (in_array('other', $mitras)) {
            if ($request->filled('other_mitra') && $request->filled('jenis_mitra_baru')) {

                // cek apakah mitra sudah ada (case insensitive)
                $cekMitra = Mitra::whereRaw('LOWER(nama) = ?', [strtolower($request->other_mitra)])->first();

                if ($cekMitra) {
                    return redirect()->route('senja.index')->with(['error' => 'Mitra sudah ada! Silakan pilih dari daftar.']);
                }

                // kalau belum ada → buat mitra baru
                $newMitra = Mitra::create([
                    'nama'           => $request->other_mitra,
                    'jenis_mitra_id' => $request->jenis_mitra_baru,
                ]);

                $mitras = array_diff($mitras, ['other']);
                $mitras[] = $newMitra->id;
            } else {
                return back()->withErrors([
                    'other_mitra' => 'Nama Mitra dan Jenis Mitra wajib diisi jika memilih Others.',
                ])->withInput();
            }
        }


        // attach mitra
        $kerjasama->mitra()->sync($mitras);

        //upload file
        foreach ($request->file('file') as $value) {
            $hashname = $value->hashName();
            $value->storeAs($hashname);

            KerjasamaFile::create([
                "file_name"     => $value->getClientOriginalName(),
                "hash_name"     => $hashname,
                "kerjasama_id"  => $kerjasama->id,
            ]);
        }

        if (session("role") == "admin" || !session("role")) {
            return redirect()->route("requestKerjasama")->with(['success' => 'Data Berhasil Disimpan!']);
        } else if (session("role") == "user") {
            return redirect()->route('inisiasiKerjasama')->with(['success' => 'Data Berhasil Disimpan!']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): View
    {
        $kerjasama = Kerjasama::findOrFail($id);

        $title = 'SENJA - Detail Kerjasama';

        return view("admin.kerjasama.detailKerjasama", compact('kerjasama', 'title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $title = 'SENJA - Edit Kerjasama';

        $tipes          = TipeKerjasama::all();
        $statuss        = StatusKerjasama::all();
        $lingkups       = LingkupKerja::all();
        $negaras        = Negara::orderBy("name")->get();
        $employees      = Employee::orderBy("nama")->get();
        $jenis_mitra    = JenisMitra::all();
        $unit           = FungsiDirektorat::orderBy("nama")->get();
        $mitras         = Mitra::whereIn("jenis_mitra_id", JenisMitra::where("status_aktif", true)
            ->pluck("id"))
            ->orderBy("nama")
            ->get();
        $data_kerjasama = Kerjasama::where("status_dokumen_id", (StatusDokumen::where("nama", "Completed")->pluck('id')))
            ->select("id", "judul_dokumen")
            ->get();

        $kerjasama = Kerjasama::findOrFail($id);
        $jenisMitra   = JenisMitra::all();

        //render view
        if (session("role") == "admin" || !session("role")) {
            return view("admin.kerjasama.editKerjasama", compact(
                'tipes',
                'statuss',
                'lingkups',
                'negaras',
                'mitras',
                'employees',
                'kerjasama',
                'title',
                "jenis_mitra",
                "data_kerjasama",
                "jenisMitra",
            ));
        } else if (session("role") == "user") {
            return view("user.editKerjasama", compact(
                'tipes',
                'statuss',
                'lingkups',
                'negaras',
                'mitras',
                'employees',
                'kerjasama',
                'title',
                "jenis_mitra",
                "unit",
                "data_kerjasama",
                "jenisMitra",
            ));
        }
    }

    public function update(Request $request, int $id)
    {
        //validate form
        $request->validate([
            'tipe'              => 'required',
            'lingkup'           => 'required',
            'nilai_kontrak'     => 'gte:0|nullable',
            'status'            => 'required',
            'negara'            => 'required',
            'no_dokumen'        => 'required',
            'judul'             => 'required',
            'tgl_mulai'         => 'required|date',
            'tgl_selesai'       => 'required|date|after:tgl_mulai',
            'mitra'             => 'required',
        ], [
            'tipe.required'             => 'Tipe kerjasama diperlukan',
            'lingkup.required'          => 'Lingkup Kerja diperlukan',
            'nilai_kontrak.gte'         => 'Nilai Kontrak tidak boleh kurang dari 0',
            'status.required'           => 'Status Kerjasama tidak boleh kosong',
            'negara.required'           => 'Negara diperlukan',
            'no_dokumen.required'       => 'Nomor Dokumen diperlukan',
            'judul.required'            => 'Judul Dokumen diperlukan',
            'tgl_mulai.required'        => 'Tanggal Mulai diperlukan',
            'tgl_selesai.required'      => 'Tanggal Selesai diperlukan',
            'tgl_selesai.after'         => 'Tanggal Selesai tidak boleh sama atau kurang dari Tanggal Mulai',
            'mitra.required'            => 'Calon Mitra diperlukan',
        ]);

        $kerjasama = Kerjasama::findOrFail($id);

        // update data kerjasama
        $kerjasama->update([
            'tipe_kerjasama_id'     => $request->tipe,
            'status_kerjasama_id'   => $request->status,
            'lingkup_kerja_id'      => $request->lingkup,
            'nilai_kontrak'         => $request->nilai_kontrak,
            'negara_id'             => $request->negara,
            'nomor_dokumen'         => $request->no_dokumen,
            'judul_dokumen'         => $request->judul,
            'tgl_mulai'             => $request->tgl_mulai,
            'tgl_selesai'           => $request->tgl_selesai,
            'status_dokumen_id'     => $kerjasama->status_dokumen_id,
            "parent_id"             => $request->relasi_dokumen,
        ]);

        $kerjasama->employee()->sync($request->namaNarahubung);

        // === HANDLE MITRA ===
        $mitras = $request->mitra;

        if (in_array("other", $mitras)) {
            // hapus "other"
            $mitras = array_diff($mitras, ["other"]);

            // kalau user isi mitra baru
            if ($request->filled("other_mitra") && $request->filled("jenis_mitra_baru")) {

                // cek apakah nama mitra sudah ada
                $cekMitra = Mitra::whereRaw('LOWER(nama) = ?', [strtolower($request->other_mitra)])->first();

                if ($cekMitra) {
                    // kalau sudah ada, balikin ke form dengan pesan error
                    return redirect()->route('senja.index')->with(['error' => 'Mitra sudah ada! Silakan pilih dari daftar.']);
                }

                // kalau belum ada → buat data baru
                $mitraBaru = Mitra::create([
                    "nama"           => $request->other_mitra,
                    "jenis_mitra_id" => $request->jenis_mitra_baru,
                ]);
                $mitras[] = $mitraBaru->id;
            }
        }

        // sync hanya ID valid (angka)
        $kerjasama->mitra()->sync($mitras);

        return redirect()->route('senja.index')->with(['success' => 'Data Berhasil Di-update!']);
    }


    public function userUpdate(Request $request, int $id): RedirectResponse
    {
        //validate form
        $request->validate([
            'file.*'            => 'mimes:pdf,doc,docx',
            'tipe'              => 'required',
            'lingkup'           => 'required',
            'nilai_kontrak'     => 'gte:0|nullable',
            'negara'            => 'required',
            'judul'             => 'required',
            'mitra'             => 'required',
        ], [
            'file.*.mimes'              => 'Hanya menerima : pdf, doc, docx',
            'tipe.required'             => 'Tipe kerjasama diperlukan',
            'lingkup.required'          => 'Lingkup Kerja diperlukan',
            'nilai_kontrak.gte'         => 'Nilai Kontrak tidak boleh kurang dari 0',
            'negara.required'           => 'Negara diperlukan',
            'judul.required'            => 'Judul Dokumen diperlukan',
            'mitra.required'            => 'Calon Mitra diperlukan',
        ]);

        $kerjasama = Kerjasama::findOrFail($id);
        if ($request->hasFile('file')) {
            // delete old file
            foreach ($kerjasama->kerjasamaFile as $value) {
                File::delete(storage_path('app/private/' . $value->hash_name));
                KerjasamaFile::destroy($value->id);
            }

            //update Kerjasama
            $kerjasama->update([
                'tipe_kerjasama_id'     => $request->tipe,
                'status_kerjasama_id'   => $request->status,
                'lingkup_kerja_id'      => $request->lingkup,
                'nilai_kontrak'         => $request->nilai_kontrak,
                'negara_id'             => $request->negara,
                'nomor_dokumen'         => $request->no_dokumen,
                'judul_dokumen'         => $request->judul,
                'tgl_mulai'             => $request->tgl_mulai,
                'tgl_selesai'           => $request->tgl_selesai,
                'status_dokumen_id'     => $kerjasama->status_dokumen_id,
            ]);

            //upload new file
            foreach ($request->file('file') as $value) {
                $filename = $value->hashName();
                $value->storeAs($filename);

                KerjasamaFile::create([
                    "file_name"     => $value->getClientOriginalName(),
                    "hash_name"     => $filename,
                    "kerjasama_id"  => $kerjasama->id,
                ]);
            }
        } else {
            //update Kerjasama
            $kerjasama->update([
                'tipe_kerjasama_id'     => $request->tipe,
                'status_kerjasama_id'   => $request->status,
                'lingkup_kerja_id'      => $request->lingkup,
                'nilai_kontrak'         => $request->nilai_kontrak,
                'negara_id'             => $request->negara,
                'nomor_dokumen'         => $request->no_dokumen,
                'judul_dokumen'         => $request->judul,
                'tgl_mulai'             => $request->tgl_mulai,
                'tgl_selesai'           => $request->tgl_selesai,
                'status_dokumen_id'     => $kerjasama->status_dokumen_id,
            ]);
        }

        $kerjasama->employee()->sync($request->namaNarahubung);
        $kerjasama->mitra()->sync($request->mitra);

        return redirect()->route('inisiasiKerjasama')->with(['success' => 'Data Berhasil Di-update!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $kerjasama = Kerjasama::findOrFail($id);

        //delete file kerjasama
        foreach ($kerjasama->kerjasamaFile as $value) {
            File::delete(storage_path('app/private/' . $value->hash_name));

            $value->delete();
        }

        // delete laporan kerjasama
        foreach ($kerjasama->laporan as $value) {
            File::delete(storage_path('app/private/' . $value->hash_name));

            $value->delete();
        }

        //delete kerjasama
        $kerjasama->delete();

        return redirect()->route('senja.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }

    public function destroyFileKerjasama(int $id): RedirectResponse
    {
        $kerjasama = Kerjasama::findOrFail($id);

        //delete file
        foreach ($kerjasama->kerjasamaFile as $value) {
            File::delete(storage_path('app/private/dump/' . $value->hash_name));
        }

        //delete kerjasama
        $kerjasama->delete();

        return redirect()->route('senja.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }

    public function downloadKerjasama($id): HttpFoundationResponse
    {
        $file = KerjasamaFile::findOrFail(Crypt::decryptString($id));

        return response()->file(storage_path('app/private/' . $file->hash_name), [
            "Content-Disposition" => 'inline; filename="' . $file->file_name . '"'
        ]);
    }

    public function downloadLaporan($id): HttpFoundationResponse
    {
        $file = Laporan::findOrFail(Crypt::decryptString($id));
        return response()->file(storage_path("\app\private/" . $file->hash_name), ["Content-Disposition" => 'inline;filename="' . $file->file_name . '"']);
    }

    public function downloadZip(Kerjasama $kerjasama): HttpFoundationResponse
    {
        $zip_file = "$kerjasama->judul_dokumen.zip"; // nama zip file

        $zip = new ZipArchive;
        $zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        foreach ($kerjasama->kerjasamaFile as $value) {
            $zip->addFile(storage_path("\app\private/$value->hash_name"), $value->file_name);
        }

        $zip->close();

        if (File::exists($zip_file)) {
            return response()->download($zip_file);
        } else {
            return redirect()->back()->with(["error" => "File tidak ada !"]);
        }
    }

    public function inisiasiKerjasama(): View
    {
        $titlePage = "SENJA - Inisiasi Kerjasama";

        $kerjasamas = Kerjasama::with([
            'lingkupKerja.parent',
            'mitra.jenisMitra',
            'negara',
            'tipeKerjasama'
        ])
            ->whereIn(
                'status_dokumen_id',
                StatusDokumen::whereNot('nama', 'Completed')->pluck('id')
            )
            ->orderBy('id', 'DESC')
            ->get();

        return view("user.inisiasiKerjasama", compact("titlePage", "kerjasamas"));
    }


    public function requestKerjasama(): View
    {
        $titlePage      = "SENJA - Request Kerjasama";
        $kerjasamas     = Kerjasama::whereNot("status_dokumen_id", (StatusDokumen::where("nama", "Completed")->pluck('id')))
            ->orderBy("id", "DESC")
            ->get();
        $statusDokumen  = StatusDokumen::all();

        return view("admin.kerjasama.requestKerjasama", compact("titlePage", "kerjasamas", "statusDokumen"));
    }

    public function updateStatusDoc(Request $request, int $id): JsonResponse
    {
        $newStatus = $request->newStatus;
        $kerjasama = Kerjasama::findOrFail($id);

        $kerjasama->status_dokumen_id   = $newStatus;
        $kerjasama->status_kerjasama_id = 1;
        $kerjasama->save();

        $status_dokumen = $kerjasama->statusDokumen->nama;

        Notification::send($kerjasama->employee, new MailNotification($kerjasama->judul_dokumen, $status_dokumen));

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Di-Update!',
        ]);
    }

    public function storeDokumen(Request $request): JsonResponse
    {
        $request->validate([
            "kerjasama_id"  => "required",
            "files"         => "required",
            "files.*"       => "mimes:pdf,docx,doc",
        ], [
            "kerjasama_id.required" => "Kerjasama is missing",
            "files.required"        => "Dokumen Kerja Sama dibutuhkan (Min. 1)",
            "files.*.mimes"         => "Hanya bisa terima pdf, doc, atau docx",
        ]);

        foreach ($request->file("files") as $value) {
            $hashname = $value->hashName();
            $value->storeAs($hashname);

            KerjasamaFile::create([
                "file_name"     => $value->getClientOriginalName(),
                "hash_name"     => $hashname,
                "kerjasama_id"  => $request->kerjasama_id,
            ]);
        }

        return response()->json([
            "success"   => true,
            "message"   => "Dokumen berhasil disimpan!",
        ]);
    }

    public function destroyDokumen(KerjasamaFile $file): JsonResponse
    {
        File::delete(storage_path('app/private/' . $file->hash_name));

        $file->delete();

        return response()->json([
            "success"   => true,
            "message"   => "Dokumen berhasil dihapus!",
        ]);
    }

    public function getKerjasama(): JsonResponse
    {
        $kerjasama = Kerjasama::where("status_dokumen_id", (StatusDokumen::where("nama", "Completed")->pluck('id')))
            ->select("id", "judul_dokumen")
            ->get();

        return response()->json([
            "success"   => true,
            "data"      => $kerjasama,
            "message"   => "Dokumen berhasil dihapus!",
        ]);
    }

    public function renewKerjasama(int $id): View
    {
        $title = 'SENJA - Edit Kerjasama';

        $tipes          = TipeKerjasama::all();
        $lingkups       = LingkupKerja::all();
        $negaras        = Negara::orderBy("name")->get();
        $employees      = Employee::orderBy("nama")->get();
        $mitras         = Mitra::whereIn("jenis_mitra_id", JenisMitra::where("status_aktif", true)
            ->pluck("id"))
            ->orderBy("nama")
            ->get();
        $data_kerjasama = Kerjasama::where("status_dokumen_id", (StatusDokumen::where("nama", "Completed")->pluck('id')))
            ->select("id", "judul_dokumen")
            ->get();

        $kerjasama = Kerjasama::findOrFail($id);

        //render view
        return view("admin.kerjasama.renewKerjasama", compact(
            'tipes',
            'lingkups',
            'negaras',
            'mitras',
            'employees',
            'kerjasama',
            'title',
            "data_kerjasama",
        ));
    }
}
