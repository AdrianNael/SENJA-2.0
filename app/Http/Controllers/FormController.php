<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\TipeForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;

class FormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $titlePage = "SENJA - Manage Form";

        $docs = Form::orderBy("id", "DESC")->get();

        return view('admin.document.manageDoc', compact("titlePage", "docs"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $titlePage = "SENJA - Upload Form";

        $tipeForm = TipeForm::all();

        return view('admin.document.createDoc', compact("titlePage", "tipeForm"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "file"      => "required|mimes:pdf,doc,docx",
            "judul_doc" => "required",
            "tipe_doc"  => "required",
        ], [
            "file.required"     => "File diperlukan",
            "file.mimes"        => "File yang diterima hanya .pdf, .doc, .docx",
            "judul_doc.required" => "Judul Dokumen diperlukan",
            "tipe_doc.required" => "Tipe Dokumen diperlukan",
        ]);

        $file = $request->file('file');
        $filename = $file->hashName();
        $file->storeAs('private', $filename);

        //create Kerjasama
        Form::create([
            'nama'          => $request->judul_doc,
            'url'           => $filename,
            'tipe_form_id'  => $request->tipe_doc,
        ]);

        return redirect()->route('form.index')->with(['success' => 'Dokumen Berhasil Disimpan!']);
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return redirect()->route("form.index");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Form $form)
    {
        $titlePage = "SENJA - Edit Form";

        $tipeForm = TipeForm::all();

        return view('admin.document.editDoc', compact("titlePage", "tipeForm", "form"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Form $form)
    {
        if ($request->file('file')) {

            $file = $request->file('file');
            $filename = $file->hashName();
            $file->storeAs('private', $filename);

            File::delete(storage_path('app/private/' . $form->url));

            //update Kerjasama
            $form->update([
                'url'           => $filename,
                'tipe_form_id'  => $request->tipe_doc,
                'nama'          => $request->judul_doc,
            ]);
        } else {
            $form->update([
                'tipe_form_id'  => $request->tipe_doc,
                'nama'          => $request->judul_doc,
            ]);
        }

        return redirect()->route('form.index')->with(['success' => 'Dokumen Berhasil Disimpan!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Form $form): RedirectResponse
    {
        //delete file
        File::delete(storage_path('app/private/' . $form->url));

        //delete form
        $form->delete();

        //redirect to index
        return redirect()->route('form.index')->with(['success' => 'Dokumen Berhasil Dihapus!']);
    }

    public function downloadDokumen($id)
    {
        $file = Form::findOrFail(Crypt::decryptString($id));
        $path = storage_path('app/private/' . $file->url);

        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan');
        }

        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="' . $file->nama . '"'
        ]);
    }
}
