<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index($id)
    {
        $phone = Employee::where('id', $id)->pluck('phone');
        $email = Employee::where('id', $id)->pluck('email');
        return response()->json(['success'=>true, 'phone'=>$phone, 'email'=>$email]);
    }

    public function get() {
        $narahubung = Employee::orderBy("nama","DESC")->get();
        return response()->json($narahubung);
    }

    public function store(Request $request) {
        $request->validate([
            "nama"      => "required|unique:employees,nama",
            "email"     => "required|unique:employees,email",
            "unit"      => "required",
        ],[
            "nama.required" => "Kolom input kosong",
            "nama.unique"   => "Narahubung sudah ada",
            "email.required"=> "Email narahubung diperlukan",
            "email.unique"  => "Email sudah digunakan",
            "unit.required" => "Fungsi/Unit diperlukan",
        ]);

        Employee::create([
            "nama"                  => $request->nama,
            "email"                 => $request->email,
            "fungsi_direktorat_id"  => $request->unit,
            "role_id"               => 2,
            "username"              => "-",
            "nip"                   => "-",
            "phone"                 => "-",
            "status_user_id"        => 1,

        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Disimpan',
        ]);
    }
}