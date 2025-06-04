<?php

namespace App\Http\Controllers;

use App\Models\JenisMitra;
use Illuminate\Contracts\View\View;
use App\Models\Kerjasama;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard){}

    public function index() : View {
        $titlePage = 'SENJA - Dashboard';

        $jenisMitra     = JenisMitra::all();
        $namaJenisMitra = JenisMitra::pluck('nama');

        $totalDocPerYear = $this->dashboard->totalDocPerYear();

        $totalDocNational       = $this->dashboard->totalDocLingkup(1);
        $totalDocInternational  = $this->dashboard->totalDocLingkup(2);

        $totalInternationalLingkupBased = $this->dashboard->totalDocMitraLingkupBased($jenisMitra,2);
        $totalNationalLingkupBased = $this->dashboard->totalDocMitraLingkupBased($jenisMitra,1);

        $sixMonthLater  = now()->addMonth(6);
        $dateIsNow      = now();

        $dueKerjasama = Kerjasama::whereBetween('tgl_selesai',[$dateIsNow, $sixMonthLater])->orderBy('tgl_selesai')->get();

        $negaraKerjasama = Kerjasama::join('negaras', 'kerjasamas.negara_id', '=', 'negaras.id')
            ->selectRaw("negaras.*, count(case when kerjasamas.status_kerjasama_id = 1 then 1 end) as y")
            ->havingRaw("count(case when kerjasamas.status_kerjasama_id = 1 then 1 end) != 0")
            ->groupBy("negaras.id")->get();

        foreach ($negaraKerjasama as $value) {
            $value->lat = floatval($value->lat);
            $value->lon = floatval($value->lon);
        }

        if (session("role")=="admin" || !session("role")) {
            return view('admin.dashboard', compact(
                'titlePage',
                'totalDocPerYear',
                'totalInternationalLingkupBased',
                'totalNationalLingkupBased',
                'namaJenisMitra',
                'dueKerjasama',
                'negaraKerjasama',
                'totalDocNational',
                'totalDocInternational'
            ));
        } else if (session("role")=="user"){
            return view('user.dashboard', compact(
                'titlePage',
                'totalDocPerYear',
                'totalInternationalLingkupBased',
                'totalNationalLingkupBased',
                'namaJenisMitra',
                'dueKerjasama',
                'negaraKerjasama',
                'totalDocNational',
                'totalDocInternational'
            ));
        }
    }
}
