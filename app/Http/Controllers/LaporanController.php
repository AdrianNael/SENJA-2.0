<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            "unit"          => "required",
            "unit.*"        => "distinct",
            "kerjasama_id"  => "required",
            "files"         => "required",
            "files.*"       => "mimes:pdf,docx,doc",
        ],[
            "unit.required"         => "Fungsi / Unit diperlukan",
            "unit.*.distinct"       => "Fungsi / Unit tidak boleh sama",
            "kerjasama_id.required" => "Kerjasama is missing",
            "files.required"        => "File Laporan dibutuhkan (Min. 1)",
            "files.*.mimes"         => "File hanya bisa terima pdf, doc, atau docx",
        ]);

        foreach ($request->file("files") as $value) {
            $hashname = $value->hashName();
            $value->storeAs($hashname);

            $laporan = Laporan::create([
                "file_name"     => $value->getClientOriginalName(),
                "hash_name"     => $hashname,
                "kerjasama_id"  => $request->kerjasama_id,
            ]);

            $laporan->uploadedBy()->sync($request->unit);
        }

        return response()->json([
            "success"   => true,
            "message"   => "Laporan berhasil disimpan!",
            "data"      => $request->all(),
        ]);
    }
}
