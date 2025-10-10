@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Edit Event</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item">Manage Event</li>
            <li class="breadcrumb-item active">Edit Event</li>
        </ol>
        <div id="error_message">
            @error("nama_event")
                <div class="alert alert-danger mt-2">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route("event.update",$event->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    
                    <div class="row align-items-center mb-4">
                        <div class="col-md-2">
                            <label for="nama_event" class="required">Nama Event</label>
                        </div>
                        <div class="col-md">
                            <input type="text" name="nama_event" id="nama_event" class="form-control" value={{ $event->nama_event }}>
                        </div>
                    </div>

                    <div class="row mb-5">
                        <div class="col-md-6">
                            <div class="row align-items-center mb-4">
                                <div class="col-md-4">
                                    <label for="tgl_mulai" class="required">Tanggal Mulai</label>
                                </div>
                                <div class="col-md">
                                    <input type="date" name="tgl_mulai" id="tgl_mulai" class="form-control" value={{ $event->tgl_mulai }}>
                                    @error("tgl_mulai")
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="tgl_selesai">Tanggal Selesai</label>
                                </div>
                                <div class="col-md">
                                    <input type="date" name="tgl_selesai" id="tgl_selesai" class="form-control" value={{ $event->tgl_selesai }}>
                                    @error("tgl_selesai")
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="row align-items-center mb-4">
                                <div class="col-md-4">
                                    <label for="waktu_mulai">Waktu Mulai</label>
                                </div>
                                <div class="col-md">
                                    <input type="time" name="waktu_mulai" id="waktu_mulai" class="form-control" value={{ $event->jam_mulai }}>
                                    @error("waktu_mulai")
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <label for="waktu_selesai">Waktu Selesai</label>
                                </div>
                                <div class="col-md">
                                    <input type="time" name="waktu_selesai" id="waktu_selesai" class="form-control" value={{ $event->jam_selesai }}>
                                    @error("waktu_selesai")
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 py-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('event.index') }}" class="btn btn-md btn-secondary">KEMBALI</a>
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