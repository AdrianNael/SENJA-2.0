<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\View\View;
use App\Models\Kalender;
use App\Models\TipeForm;

class InformasiController extends Controller
{
    public function index(): View
    {
        $titlePage = "SENJA - Informasi";

        $calendar = Kalender::all();
        $events = [];

        foreach ($calendar as $item) {
            if ($item->jam_mulai) {
                $events[] = [
                    "title" => $item->nama_event,
                    "start" => $item->tgl_mulai . "T" . $item->jam_mulai,
                    "end"   => $item->tgl_selesai . "T" . $item->jam_selesai,
                ];
            } else {
                $events[] = [
                    "title" => $item->nama_event,
                    "start" => $item->tgl_mulai,
                    "end"   => $item->tgl_selesai
                ];
            }
        }

        $pedoman    = Form::where('tipe_form_id', (TipeForm::where('nama', 'Pedoman'))->pluck('id'))->orderBy("nama")->get();
        $peraturan  = Form::where('tipe_form_id', (TipeForm::where('nama', 'Peraturan'))->pluck('id'))->orderBy("nama")->get();
        $sop        = Form::where('tipe_form_id', (TipeForm::where('nama', 'SOP'))->pluck('id'))->orderBy("nama")->get();
        $template   = Form::where('tipe_form_id', (TipeForm::where('nama', 'Template'))->pluck('id'))->orderBy("nama")->get();


        if (session("role") == "admin" || !session("role")) {
            return view("admin.information", compact("titlePage", "pedoman", "peraturan", "sop", "template", "events"));
        } else if (session("role") == "user") {
            return view("user.information", compact("titlePage", "pedoman", "peraturan", "sop", "template", "events"));
        }
    }
}
