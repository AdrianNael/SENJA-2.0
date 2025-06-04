@extends('user.layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Daftar Kerja Sama</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Daftar Kerja Sama</li>
        </ol>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-striped datatable-table-index" id="datatablesSimpleUserDaftar">
                        <thead>
                            <tr>
                                <th scope="col">Lingkup</th>
                                <th scope="col">Jenis Mitra</th>
                                <th scope="col">Nama Mitra</th>
                                <th scope="col">Negara</th>
                                <th scope="col">Tipe Kerja Sama</th>
                                <th scope="col">Judul</th>
                                <th scope="col">Berakhir</th>
                                <th scope="col">Status</th>
                                <th scope="col">Upload Dokumen</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kerjasamas as $kerjasama)
                                <tr>
                                    <td>
                                        {{ $kerjasama->lingkupKerja->nama }}
                                    </td>
                                    <td>
                                        @foreach ($kerjasama->mitra as $item)
                                            {{ $item->jenisMitra->nama }}<br>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($kerjasama->mitra as $item)
                                            {{ $item->nama }}<br>
                                        @endforeach
                                    </td>
                                    <td>{{ $kerjasama->negara->name }}</td>
                                    <td>{{ $kerjasama->tipeKerjasama->nama }}</td>
                                    <td>{{ $kerjasama->judul_dokumen }}</td>
                                    <td data-order={{ Carbon\Carbon::parse($kerjasama->tgl_selesai)->timestamp }}>
                                        {{ Carbon\Carbon::parse($kerjasama->tgl_selesai)->format('d-m-Y') }}
                                    </td>
                                    <td>{{ $kerjasama->statusKerjasama->nama }}</td>
                                    <td>
                                        {{-- @if ($kerjasama->file)
                                            <i class="fa-solid fa-check" style="color: #63E6BE;"></i>
                                        @else
                                            <i class="fa-solid fa-file-arrow-up fa-2xl"></i>
                                        @endif --}}
                                        <button type="button" class="btn btn-seceondary upload-file" data-id={{ $kerjasama->id }}>
                                            <i class="fa-solid fa-file-arrow-up fa-2xl upload-file"></i>
                                        </button>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" crossorigin="anonymous"></script>
    <script src="/js/datatables-simple-demo.js"></script>

    @include("components.modalLaporan")

    <script>
        document.title = "{{ $title }}";

        //message with sweetalert
        @if(session('success'))
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000
            });
        @elseif(session('error'))
            Swal.fire({
                icon: "error",
                title: "GAGAL!",
                text: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 3000
            });
        @endif

        if (sessionStorage.getItem('pageRefreshed')) {
            sessionStorage.clear();
        }

    </script>

@endsection
