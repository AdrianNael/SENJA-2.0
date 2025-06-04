<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\JenisMitra;
use Illuminate\Http\Request;

class JenisMitraController extends Controller
{
    public function index() {
        $titlePage  = "SENJA - Jenis Mitra";
        $jenisMitra = JenisMitra::orderBy("id")->get();

        return view("admin.jenisMitra", compact("titlePage","jenisMitra"));
    }

    public function store(Request $request) {
        $request->validate([
            "jenisMitra"    => "required"
        ],[
            "jenisMitra.required"   => "Kolom input kosong",
        ]);

        JenisMitra::create([
            "nama"          => $request->jenisMitra,
            "status_aktif"  => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Disimpan',
        ]);
    }

    public function updateStatus(JenisMitra $jenisMitra) {
        $val = !($jenisMitra->status_aktif);

        $jenisMitra->status_aktif = $val;
        $jenisMitra->save();

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Disimpan',
        ]);
    }
}
