<?php

namespace App\Http\Controllers;

use App\Models\TipeKerjasama;
use Illuminate\Http\Request;

class TipeKerjasamaController extends Controller
{
    public function index() {
        $titlePage = "SENJA - Tipe Kerja Sama";
        $tipe  = TipeKerjasama::all();

        return view("admin.tipeKerjasama", compact("titlePage","tipe"));
    }

    public function get() {
        $tipe = TipeKerjasama::orderBy("id","DESC")->get();

        return response()->json($tipe);
    }

    public function store(Request $request) {
        $request->validate([
            "tipe" => "required|unique:tipe_kerjasamas,nama"
        ],[
            "tipe.required" => "Kolom input kosong",
            "tipe.unique"   => "Tipe kerjasama sudah ada",
        ]);

        TipeKerjasama::create([
            "nama" => $request->tipe,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Disimpan',
        ]);
    }

    public function destroy(TipeKerjasama $tipe) {
        $tipe->delete();

        return redirect()->route('tipeKerjasama.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
