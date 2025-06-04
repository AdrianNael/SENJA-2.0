@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Lingkup Kerja</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Lingkup Kerja</li>
        </ol>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div>
                    <button type="button" class="btn btn-primary mb-3" id="lingkupBaru"><i class="fa-solid fa-plus"></i> Lingkup Kerja Baru</button>
                </div>
                <div class="table-responsive">
                    <table class="table-striped datatable-table-index" id="datatablesSimpleManageData">
                        <thead>
                            <tr>
                                <th scope="col">Lingkup Kerja</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lingkup as $item)
                                <tr>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route("lingkupkerja.delete", $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger px-3" >
                                                <i class="fa-regular fa-trash-can fa-lg"></i>
                                            </button>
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

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" crossorigin="anonymous"></script>
    <script src="/js/datatables-simple-demo.js"></script>

    @include('components.modalLingkupKerja')

    <script>
        document.title = "{{ $titlePage }}";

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
