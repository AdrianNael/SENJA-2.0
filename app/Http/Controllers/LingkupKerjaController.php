<?php

namespace App\Http\Controllers;

use App\Models\LingkupKerja;
use Illuminate\Http\Request;

class LingkupKerjaController extends Controller
{
    public function index() {
        $titlePage  = "SENJA - Lingkup Kerja";
        $lingkup    = LingkupKerja::all();

        return view("admin.lingkupKerja", compact("titlePage","lingkup"));
    }

    public function get() {
        $lingkup = LingkupKerja::orderBy("id","DESC")->get();

        return response()->json($lingkup);
    }

    public function store(Request $request) {
        $request->validate([
            "lingkup" => "required|unique:lingkup_kerjas,nama"
        ],[
            "lingkup.required" => "Kolom input kosong",
            "lingkup.unique"   => "Lingkup kerja sudah ada",
        ]);

        LingkupKerja::create([
            "nama" => $request->lingkup,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Disimpan',
        ]);
    }

    public function destroy(LingkupKerja $lingkup) {
        $lingkup->delete();

        return redirect()->route('lingkupKerja.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
