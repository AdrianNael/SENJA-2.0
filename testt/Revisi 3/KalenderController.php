<?php

namespace App\Http\Controllers;

use App\Models\Kalender;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KalenderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        $titlePage = "SENJA - Manage Event";

        // $events = array();
        $events = Kalender::orderBy("tgl_mulai")->orderBy("jam_mulai")->get();

        return view("admin.event.manageEvent", compact("titlePage","events"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View
    {
        $titlePage = "SENJA - Create Event";

        return view("admin.event.createEvent", compact("titlePage"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->tgl_selesai) {
            $request->validate([
                "nama_event"    => "required",
                "tgl_mulai"     => "required|date",
                "tgl_selesai"   => "date|after_or_equal:tgl_mulai",
            ],[
                "nama_event.required"       => "Nama Event diperlukan",
                "tgl_mulai.required"        => "Tanggal Mulai diperlukan",
                "tgl_selesai.after_or_equal"=> "Tanggal Selesai tidak boleh kurang dari Tanggal Mulai",
            ]);

            if ($request->waktu_selesai) {
                $request->validate([
                    "waktu_mulai"   => "required",
                    "waktu_selesai" => "after:waktu_mulai"
                ],[
                    "waktu_mulai.required"  => "Waktu Mulai diperlukan",
                    "waktu_selesai.after"   => "Waktu Selesai tidak boleh sama atau kurang dari Waktu Mulai",
                ]);
            }
            
            Kalender::create([
                "nama_event"    => $request->nama_event,
                "tgl_mulai"     => $request->tgl_mulai,
                "tgl_selesai"   => $request->tgl_selesai,
                "jam_mulai"     => $request->waktu_mulai,
                "jam_selesai"   => $request->waktu_selesai,
            ]);
        } else {
            $request->validate([
                "nama_event"    => "required",
                "tgl_mulai"     => "required|date",
            ],[
                "nama_event.required"   => "Nama Event diperlukan",
                "tgl_mulai.required"    => "Tanggal Mulai diperlukan",
            ]);

            if ($request->waktu_selesai) {
                $request->validate([
                    "waktu_mulai"   => "required",
                    "waktu_selesai" => "after:waktu_mulai"
                ],[
                    "waktu_mulai.required"  => "Waktu Mulai diperlukan",
                    "waktu_selesai.after"   => "Waktu Selesai tidak boleh sama atau kurang dari Waktu Mulai",
                ]);
            }
            
            Kalender::create([
                "nama_event"    => $request->nama_event,
                "tgl_mulai"     => $request->tgl_mulai,
                "tgl_selesai"   => $request->tgl_mulai,
                "jam_mulai"     => $request->waktu_mulai,
                "jam_selesai"   => $request->waktu_selesai,
            ]);
        }

        return redirect()->route("event.index")->with(["success" => "Event Berhasil Disimpan!"]);
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return redirect()->route("event.index");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kalender $event) : View
    {
        $titlePage = "SENJA - Edit Event";        

        return view("admin.event.editEvent",compact("titlePage","event"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kalender $event)
    {
        $rules = [
            "nama_event"  => "required",
            "tgl_mulai"   => "required|date",
            "tgl_selesai" => "nullable|date|after_or_equal:tgl_mulai", // Wajib jika diisi, harus setelah Tgl Mulai
            "waktu_mulai" => "nullable|required_with:waktu_selesai", // Wajib jika Waktu Selesai diisi
            "waktu_selesai" => "nullable",
        ];

        $messages = [
            "nama_event.required"           => "Nama Event diperlukan",
            "tgl_mulai.required"            => "Tanggal Mulai diperlukan",
            "tgl_selesai.after_or_equal"    => "Tanggal Selesai tidak boleh kurang dari Tanggal Mulai",
            "waktu_mulai.required_with"     => "Waktu Mulai diperlukan jika Waktu Selesai diisi",
            "waktu_selesai.after"           => "Waktu Selesai harus setelah Waktu Mulai pada hari yang sama.",
        ];

        // 🚨 LOGIKA PERBAIKAN: Jika tanggalnya SAMA, Waktu Selesai harus setelah Waktu Mulai.
        if ($request->tgl_mulai == $request->tgl_selesai && $request->filled('waktu_mulai') && $request->filled('waktu_selesai')) {
            $rules['waktu_selesai'] = 'required|after:waktu_mulai';
            $rules['waktu_mulai']   = 'required'; // Wajib jika tgl sama dan waktu diisi
        }

        // Lakukan validasi
        $request->validate($rules, $messages);

        // Tentukan tgl_selesai jika tidak diisi (mengikuti logika awal Anda)
        $tgl_selesai = $request->tgl_selesai ?? $request->tgl_mulai;

        // Update data
        $event->update([
            "nama_event"  => $request->nama_event,
            "tgl_mulai"   => $request->tgl_mulai,
            "tgl_selesai" => $tgl_selesai,
            "jam_mulai"   => $request->waktu_mulai,
            "jam_selesai" => $request->waktu_selesai,
        ]);

        return redirect()->route("event.index")->with(["success" => "Event Berhasil Disimpan!"]);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kalender $event)
    {
        //delete event
        $event->delete();

        //redirect to index
        return redirect()->route('event.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
