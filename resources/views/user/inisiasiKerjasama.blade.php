@extends('user.layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Inisiasi Kerja Sama</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Inisiasi Kerja Sama</li>
        </ol>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div>
                    <a href="{{ route('senja.create') }}" class="btn btn-primary mb-3"><i class="fa-solid fa-plus"></i> Kerja
                        Sama Baru</a>
                </div>
                <div class="table-responsive">
                    <table class="table-striped datatable-table-index" id="datatablesSimpleUserDaftarInisiasi">
                        <thead>
                            <tr>
                                <th scope="col">Lingkup</th>
                                <th scope="col">Jenis Mitra</th>
                                <th scope="col">Nama Mitra</th>
                                <th scope="col">Negara</th>
                                <th scope="col">Tipe Kerja Sama</th>
                                <th scope="col">Judul</th>
                                <th scope="col">Berakhir</th>
                                <th scope="col">Dokumen</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kerjasamas as $kerjasama)
                                <tr>
                                    <td>
                                        {{ $kerjasama->lingkupKerja->nama ?? '-' }}
                                    </td>
                                    <td>
                                        @foreach ($kerjasama->mitra as $item)
                                            {{ $item->jenisMitra->nama ?? '-' }}<br>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($kerjasama->mitra as $item)
                                            {{ $item->nama ?? '-' }}<br>
                                        @endforeach
                                    </td>
                                    <td>{{ $kerjasama->negara->name ?? '-' }}</td>
                                    <td>{{ $kerjasama->tipeKerjasama->nama ?? '-' }}</td>
                                    <td>{{ $kerjasama->judul_dokumen }}</td>
                                    <td data-order={{ Carbon\Carbon::parse($kerjasama->tgl_selesai)->timestamp }}>
                                        {{ Carbon\Carbon::parse($kerjasama->tgl_selesai)->format('d-m-Y') }}
                                    </td>
                                    <td>
                                        <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                            action="{{ route('senja.destroy', $kerjasama->id) }}" method="POST">
                                            <div class="vstack gap-1">
                                                <a href="{{ route('senja.edit', $kerjasama->id) }}"
                                                    class="btn btn-sm btn-success mr-1">
                                                    <i class="fa-regular fa-pen-to-square fa-lg"></i>
                                                </a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger mr-1">
                                                    <i class="fa-regular fa-trash-can fa-lg"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" crossorigin="anonymous"></script>
    <script src="/js/datatables-simple-demo.js"></script>

    <script>
        document.title = "{{ $titlePage }}";

        //message with sweetalert
        @if (session('success'))
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000
            });
        @elseif (session('error'))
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
