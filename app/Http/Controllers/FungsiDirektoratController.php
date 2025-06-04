<?php

namespace App\Http\Controllers;

use App\Models\FungsiDirektorat;
use Illuminate\Http\Request;

class FungsiDirektoratController extends Controller
{
    public function get() {
        $fungsi = FungsiDirektorat::orderBy("nama")->get();

        return response()->json($fungsi);
    }
}
