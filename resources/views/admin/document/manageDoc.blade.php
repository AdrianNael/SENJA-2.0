@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Dokumen Template/Pedoman</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dokumen Template/Pedoman</li>
        </ol>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div>
                    <a href="{{ route('form.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Dokumen Baru</a>
                </div>
                <div class="table-responsive">
                    <table class="table-striped datatable-table-dashboard" id="datatablesSimpleDashboard">
                        <thead>
                            <tr>
                                <th scope="col">No.</th>
                                <th scope="col">Nama Dokumen</th>
                                <th scope="col">Tipe Dokumen</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($docs as $form)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><a href={{ route('downloadDokumen', Crypt::encryptString($form->id)) }} target="_blank" rel="noopener noreferrer">{{ $form->nama }}</a></td>
                                    <td>{{ $form->tipeForm->nama }}</td>
                                    <td>
                                        <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('form.destroy', $form->id) }}" method="POST">
                                            <div class="vstack gap-1">
                                                <a href="{{ route('form.edit', $form->id) }}" class="btn btn-sm btn-success mr-1" >
                                                    <i class="fa-regular fa-pen-to-square fa-lg"></i>
                                                </a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger mr-1" >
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
