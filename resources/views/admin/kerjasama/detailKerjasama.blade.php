@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Detail Kerja Sama</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item">Daftar Kerja Sama</li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2>{{ $kerjasama->judul_dokumen }}</h2>
                <hr />
                <div class="row">
                    <div class="col-md-6">
                        <h5>Nomor Dokumen</h5>
                        <p>
                            @if ($kerjasama->nomor_dokumen)
                                {{ $kerjasama->nomor_dokumen }}
                            @else
                                -
                            @endif
                        </p>
                        <hr />
                        <h5>Nilai Kontrak</h5>
                        <p>
                            @if ($kerjasama->nilai_kontrak)
                                {{ 'Rp ' . number_format($kerjasama->nilai_kontrak, 2, ',', '.') }}
                            @else
                                -
                            @endif
                        </p>
                        <hr />
                        <h5>Tipe Kerja Sama</h5>
                        <p>{{ $kerjasama->tipeKerjasama->nama }}</p>
                        <hr />
                        <h5>Status Kerja Sama</h5>
                        <p>
                            @if ($kerjasama->statusKerjasama)
                                {{ $kerjasama->statusKerjasama->nama }}
                            @else
                                Tidak Aktif
                            @endif
                        </p>
                        <hr />
                    </div>
                    <div class="col-md-6">
                        <h5>Lingkup Kerja</h5>
                        <p>{{ $kerjasama->lingkupKerja->nama }}</p>
                        <hr />
                        <h5>Mitra</h5>
                        <ul>
                            @foreach ($kerjasama->mitra as $item)
                                <li>{{ $item->nama }}</li>
                            @endforeach
                        </ul>
                        <hr />
                        <h5>Negara</h5>
                        <p>{{ $kerjasama->negara->name }}</p>
                        <hr />
                        <div class="row m-auto">
                            <div class="col-md-6">
                                <h5>Tanggal Mulai</h5>
                                <p>
                                    @if ($kerjasama->tgl_mulai)
                                        {{ Carbon\Carbon::parse($kerjasama->tgl_mulai)->format('d-m-Y') }}
                                    @else
                                        –
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h5>Tanggal Selesai</h5>
                                <p>
                                    @if ($kerjasama->tgl_selesai)
                                        {{ Carbon\Carbon::parse($kerjasama->tgl_selesai)->format('d-m-Y') }}
                                </p>
                            @else
                                –
                                @endif
                            </div>
                            <hr />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-10">
                                <h5>Dokumen</h5>
                            </div>
                            <div class="col-md"><button class="btn btn-primary btn-sm" id="uploadFile"
                                    data-id="{{ $kerjasama->id }}"><i class="fa-solid fa-plus"></i></button></div>
                        </div>
                        <hr />
                        <ul>
                            @foreach ($kerjasama->kerjasamaFile as $file)
                                <li class="my-1" id="dok-kerja-{{ $file->id }}">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <a href="{{ route('downloadKerjasama', Crypt::encryptString($file->id)) }}"
                                                target="_blank" rel="noopener noreferrer">{{ $file->file_name }}</a>
                                        </div>
                                        <div class="col-md">
                                            <button type="submit" class="btn btn-sm btn-danger delete-dok-kerja"
                                                data-id="{{ $file->id }}">
                                                <i class="fa-regular fa-trash-can fa-lg"></i>
                                            </button>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5>Narahubung</h5>
                        <hr />
                        <ul>
                            @foreach ($kerjasama->employee as $pic)
                                <li>{{ $pic->nama }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5>Laporan</h5>
                <hr />
                <div class="row">
                    <div class="col-md">
                        <ul>
                            @php
                                $i = 0;
                            @endphp
                            @foreach ($kerjasama->laporan as $file)
                                <li class="mb-3">
                                    <a href="{{ route('downloadLaporan', Crypt::encryptString($file->id)) }}"
                                        target="_blank" rel="noopener noreferrer">{{ $file->file_name }}</a>
                                    <br>Uploaded by
                                    @foreach ($file->uploadedBy as $item)
                                        {{ $item->nama }}@if ($loop->iteration < $file->uploadedBy->count())
                                            ,
                                        @endif
                                    @endforeach
                                </li>
                                @php
                                    $i++;
                                @endphp
                                @if ($i % 5 === 0)
                        </ul>
                    </div>
                    <div class="col-md">
                        <ul>
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
                <hr />
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{ url()->previous() }}" class="btn btn-md btn-secondary">KEMBALI</a>
                    <a href="{{ route('senja.edit', $kerjasama->id) }}" class="btn btn-md btn-success">EDIT</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" crossorigin="anonymous"></script>

    @include('components.modalDokumenKerjasama')

    <script>
        $(document).ready(function() {
            document.title = "{{ $title }}";

            $('.delete-dok-kerja').click(function(e) {
                e.preventDefault();

                //define variable
                let id = $(this).data("id");
                let token = $("meta[name='csrf-token']").attr("content");

                Swal.fire({
                    title: 'Apakah Kamu Yakin?',
                    text: "ingin menghapus dokumen ini!",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: 'TIDAK',
                    confirmButtonText: 'YA, HAPUS!'
                }).then((result) => {
                    if (result.isConfirmed) {

                        $.ajax({
                            url: `/delete_dokumen_kerjasama/${id}`,
                            type: "DELETE",
                            cache: false,
                            data: {
                                "_token": token
                            },
                            success: function(response) {
                                // $(document).ajaxStop(function(){
                                //     window.location.reload();
                                // });

                                $(`#dok-kerja-${id}`).remove();
                            },
                            error: function(error) {}
                        });
                    }
                })
            });
        })
    </script>
@endsection
