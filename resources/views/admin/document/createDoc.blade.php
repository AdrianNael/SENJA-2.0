@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Upload Dokumen</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item">Manage Dokumen</li>
            <li class="breadcrumb-item active">Upload Dokumen</li>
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
                <form action="{{ route("form.store") }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <label for="tipe_doc" class="required">Tipe Dokumen</label>
                            </div>
                            <div class="col-md">
                                <select class="form-select" name="tipe_doc" id="tipe_doc">
                                    <option disabled selected>Pilih Tipe Dokumen</option>
                                    @foreach ($tipeForm as $tipe)
                                        <option value={{ $tipe->id }} @if(old("tipe_doc")==$tipe->id)selected @endif>
                                            {{ $tipe->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <label for="judul_doc" class="required">Judul Dokumen</label>
                            </div>
                            <div class="col-md">
                                <input type="text" name="judul_doc" id="judul_doc" class="form-control" value="{{ old("judul_doc") }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <label for="file" class="required">Upload File</label>
                            </div>
                            <div class="col-md">
                                <input type="file" name="file" id="file" class="form-control" accept=".pdf,.doc,.docx">
                            </div>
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