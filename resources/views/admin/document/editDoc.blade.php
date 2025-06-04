@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Edit Dokumen</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item">Manage Dokumen</li>
            <li class="breadcrumb-item active">Edit Dokumen</li>
        </ol>
        <div id="error_message">
            @error("judul_doc")
                <div class="alert alert-danger mt-2">
                    {{ $message }}
                </div>
            @enderror
            @error("tipe_doc")
                <div class="alert alert-danger mt-2">
                    {{ $message }}
                </div>
            @enderror
            @error("file")
                <div class="alert alert-danger mt-2">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('form.update',$form->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")

                    <div class="row align-items-center mb-4">
                        <div class="col-md-2">
                            <label for="tipe_doc">Tipe Dokumen</label>
                        </div>
                        <div class="col-md">
                            <select class="form-select" name="tipe_doc" id="tipe_doc">
                                <option disabled>Pilih Tipe Dokumen</option>
                                @foreach ($tipeForm as $tipe)
                                    <option value={{ $tipe->id }} @if($form->tipe_doc_id==$tipe->id)selected @endif>
                                        {{ $tipe->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row align-items-center mb-4">
                        <div class="col-md-2">
                            <label for="judul_doc">Judul Dokumen</label>
                        </div>
                        <div class="col-md">
                            <input type="text" name="judul_doc" id="judul_doc" class="form-control" value={{ $form->nama }}>
                        </div>
                    </div>
                    <div class="row align-items-center mb-4">
                        <div class="col-md-2">
                            <label for="file">Upload File</label>
                        </div>
                        <div class="col-md">
                            <input type="file" name="file" id="file" class="form-control">
                        </div>
                    </div>
                        
                    <div class="d-grid gap-2 py-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('form.index') }}" class="btn btn-md btn-secondary">KEMBALI</a>
                        <button type="submit" class="btn btn-md btn-primary me-3">SAVE</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>

        document.title = "{{ $titlePage }}";

    </script>

@endsection