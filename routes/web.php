<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\FungsiDirektoratController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\JenisMitraController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\KerjasamaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LingkupKerjaController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\TipeKerjasamaController;
use App\Http\Controllers\SsoController;
use App\Http\Controllers\AuthController;

use App\Models\Employee;
use App\Models\FungsiDirektorat;
use App\Models\JenisMitra;
use App\Models\TipeKerjasama;
use Illuminate\Support\Facades\Route;


use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;

Route::get('/sso-login', [SsoController::class, 'ssoLogin']);
Route::get('/sso/update-user', [SsoController::class, 'updateUser']);
Route::get('/logout', [SsoController::class, 'logout'])->name('logout');
Route::get('/login', function () {
    return redirect('https://sso-dev.universitaspertamina.ac.id/login');
})->name('login');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return view('welcome');
    });

    Route::get('/employee/{id}', [EmployeeController::class, 'index'])->name("narahubung.find");
    Route::get("/employee", [EmployeeController::class, "get"])->name("narahubung.get");
    Route::post("/employee_baru", [EmployeeController::class, "store"])->name("narahubung.store");

    // Lingkup Kerja
    Route::get("/senja/lingkup_kerjasama", [LingkupKerjaController::class, "index"])->name("lingkupKerja.index");
    Route::get("/lingkup_kerjasama", [LingkupKerjaController::class, "get"])->name("lingkupKerja.get");
    Route::post("/lingkup_kerja_baru", [LingkupKerjaController::class, "store"])->name("lingkupKerja.store");
    Route::delete("/lingkup_kerjasama/{lingkup}", [LingkupKerjaController::class, "destroy"])->name("lingkupkerja.delete");

    // Tipe Kerja Sama
    Route::get("/senja/tipe_kerja", [TipeKerjasamaController::class, "index"])->name("tipeKerjasama.index");
    Route::get("/tipe_kerjasama", [TipeKerjasamaController::class, "get"])->name("tipeKerjasama.get");
    Route::post("/tipe_kerjasama_baru", [TipeKerjasamaController::class, "store"])->name("tipeKerjasama.store");
    Route::delete("/tipe_kerjasama/{tipe}", [TipeKerjasamaController::class, "destroy"])->name("tipeKerjasama.delete");

    // Mitra
    Route::get("/senja/mitra", [MitraController::class, "index"])->name("mitra.index");
    Route::get("/mitra", [MitraController::class, "get"])->name("mitra.get");
    Route::post("/mitra_baru", [MitraController::class, "store"])->name("mitra.store");

    // Jenis Mitra
    Route::get("/senja/jenis_mitra", [JenisMitraController::class, "index"])->name("jenisMitra.index");
    Route::post("/jenis_mitra_baru", [JenisMitraController::class, "store"])->name("jenisMitra.store");
    Route::put("/update_status_jenis_mitra/{jenis_mitra}", [JenisMitraController::class, "updateStatus"])->name("jenisMitra.updateStatus");

    Route::post("/laporan", [LaporanController::class, "store"])->name("laporan.store");
    Route::post('/dokumen_kerjasama', [KerjasamaController::class, "storeDokumen"])->name("kerjasama.storeDokumen");
    Route::delete("/delete_dokumen_kerjasama/{file}", [KerjasamaController::class, "destroyDokumen"])->name("kerjasama.deleteDokumen");

    Route::get("/fungsi_unit", [FungsiDirektoratController::class, "get"])->name("fungsi.get");

    Route::put("/update_status_dokumen/{id}", [KerjasamaController::class, "updateStatusDoc"])->name("updateStatusDoc");

    Route::get('/senja/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/senja/informasi', [InformasiController::class, "index"])->name("informasi");

    Route::get('/get_dokumen/{url}', [FormController::class, 'downloadDokumen'])->name("downloadDokumen");

    Route::get('/senja/get_laporan/{id}', [KerjasamaController::class, 'downloadLaporan'])->name("downloadLaporan");
    Route::get('/senja/get_file_kerjasama/{id}', [KerjasamaController::class, 'downloadKerjasama'])->name("downloadKerjasama");
    Route::get('/senja/get_file_zip/{kerjasama}', [KerjasamaController::class, 'downloadZip'])->name("downloadZip");

    Route::get("/senja/request_kerjasama", [KerjasamaController::class, "requestKerjasama"])->name("requestKerjasama");

    Route::get('/senja/inisiasi_kerjasama', [KerjasamaController::class, "inisiasiKerjasama"])->name("inisiasiKerjasama");
    Route::put('/senja/{senja}/u_update', [KerjasamaController::class, "userUpdate"])->name("userUpdate");

    Route::get("/senja/{id}/renew", [KerjasamaController::class, "renewKerjasama"])->name("senja.renew");

    // menggunakan resource
    Route::resource("/senja/event", KalenderController::class);
    Route::resource("/senja/form", FormController::class);
    Route::resource('senja', KerjasamaController::class);

    // Route::get('/switch', function () {
    //     if (session("role") == "user" || !session("role")) {
    //         session(["role" => "admin"]);
    //     } else if (session("role") == "admin") {
    //         session(["role" => "user"]);
    //     }

    //     return redirect(route("senja.index"));
    // })->name("switch");
});
