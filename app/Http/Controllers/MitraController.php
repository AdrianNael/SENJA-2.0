<?php

namespace App\Http\Controllers;

use App\Models\JenisMitra;
use App\Models\Mitra;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    public function index() {
        $titlePage      = "SENJA - Mitra";
        $mitra          = Mitra::orderBy("nama")->get();
        $jenisMitra   = JenisMitra::all();

        return view("admin.mitra", compact("titlePage","mitra","jenisMitra"));
    }
    public function get() {
        $mitra  = Mitra::orderBy("nama","DESC")->get();

        return response()->json($mitra);
    }

    public function store(Request $request) {
        $request->validate([
            "mitra"         => "required|unique:mitras,nama",
            "jenis_mitra"   => "required",
        ],[
            "mitra.required"        => "Kolom input kosong",
            "mitra.unique"          => "Mitra sudah ada",
            "jenis_mitra.required"  => "Jenis mitra diperlukan",
        ]);

        Mitra::create([
            "nama"          => $request->mitra,
            "jenis_mitra_id"=> $request->jenis_mitra,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Disimpan',
        ]);
    }
}
