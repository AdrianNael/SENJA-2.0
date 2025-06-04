@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Event Kalender</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Event Kalender</li>
        </ol>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div>
                    <a href="{{ route('event.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> New Event</a>
                </div>
                <div class="table-responsive">
                    <table class="table-striped datatable-table-dashboard" id="datatablesSimpleDashboard">
                        <thead>
                            <tr>
                                <th scope="col">No.</th>
                                <th scope="col">Nama Event</th>
                                <th scope="col">Tanggal Mulai</th>
                                <th scope="col">Tanggal Selesai</th>
                                <th scope="col">Waktu Mulai</th>
                                <th scope="col">Waktu Selesai</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($events as $event)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $event->nama_event }}</td>
                                    <td>{{ Carbon\Carbon::parse($event->tgl_mulai)->format('d-m-Y') }}</td>
                                    <td>{{ Carbon\Carbon::parse($event->tgl_selesai)->format('d-m-Y') }}</td>
                                    <td>
                                        @if ($event->jam_mulai)
                                            {{ Carbon\Carbon::parse($event->jam_mulai)->format('H:i') }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($event->jam_selesai)
                                            {{ Carbon\Carbon::parse($event->jam_selesai)->format('H:i') }}</td>
                                        @endif
                                    <td>
                                        <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('event.destroy', $event->id) }}" method="POST">
                                            <div class="vstack gap-1">
                                                <a href="{{ route('event.edit', $event->id) }}" class="btn btn-sm btn-success mr-1" >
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
