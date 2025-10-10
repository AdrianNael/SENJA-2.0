@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Daftar Kerja Sama</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Daftar Kerja Sama</li>
        </ol>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div>
                    <a href="{{ route('senja.create') }}" class="btn btn-primary mb-3"><i class="fa-solid fa-plus"></i> Kerja
                        Sama Baru</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped shadow-sm" id="datatablesSimpleAdminDaftar">
                        <thead>
                            <tr class="text-center align-middle">
                                <th>Lingkup</th>
                                <th>Jenis Mitra</th>
                                <th>Mitra</th>
                                <th rowspan="2">Kontak Mitra</th>
                                <th>Negara</th>
                                <th>Tipe Kerja Sama</th>
                                <th>Nomor Dokumen</th>
                                <th>Judul</th>
                                <th>Mulai</th>
                                <th>Selesai</th>
                                <th>Status Kerja Sama</th>
                                <th rowspan="2">Aksi</th>
                            </tr>
                            <tr>
                                <th class="filter"></th>
                                <th class="filter"></th>
                                <th class="filter"></th>
                                <th class="filter"></th>
                                <th class="filter"></th>
                                <th class="filter"></th>
                                <th class="filter"></th>
                                <th class="filter"></th>
                                <th class="filter"></th>
                                <th class="filter"></th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider align-middle">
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
                                    <td>
                                        <div style="text-align:center">
                                            <button type="button" class="btn btn-primary" id="kontak_mitra"><i
                                                    class="fa-solid fa-address-book"></i></button>
                                        </div>
                                    </td>
                                    <td>{{ $kerjasama->negara->name }}</td>
                                    <td>{{ $kerjasama->tipeKerjasama->nama }}</td>
                                    <td>{{ $kerjasama->nomor_dokumen }}</td>
                                    <td>{{ $kerjasama->judul_dokumen }}</td>
                                    <td>
                                        @if ($kerjasama->tgl_mulai)
                                            {{ Carbon\Carbon::parse($kerjasama->tgl_mulai)->format('d-m-Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($kerjasama->tgl_selesai)
                                            {{ Carbon\Carbon::parse($kerjasama->tgl_selesai)->format('d-m-Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $kerjasama->statusKerjasama->nama ?? '-' }}</td>
                                    <td>
                                        <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                            action="{{ route('senja.destroy', $kerjasama->id) }}" method="POST">
                                            <div class="vstack gap-1">
                                                <a href="{{ route('senja.show', $kerjasama->id) }}"
                                                    class="btn btn-sm btn-dark mr-1">
                                                    <i class="fa-regular fa-eye fa-lg"></i>
                                                </a>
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
        document.title = "{{ $title }}";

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

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.3/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.bootstrap5.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.html5.min.js"></script>

    <script>
        let optionsAdminDaftar = {
            layout: {
                topEnd: {
                    search: {
                        placeholder: 'Search'
                    },
                    buttons: [{
                        extend: 'csv',
                        className: 'btn-primary',
                        exportOptions: {
                            customizeData: function(data) {
                                // Remove the second header row by popping it off the array
                                data.headerStructure.pop();
                            },
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
                        }
                    }]
                }
            },
            columnDefs: [{
                    targets: 10,
                    searchable: false
                },
                {
                    className: 'dt-center',
                    target: '_all'
                }
            ],
            ordering: false,
            lengthMenu: [5, 10, 25, 50],
            initComplete: function() {
                this.api().columns([0, 1, 4, 5, 8, 9, 10]).every(function() {
                    var column = this;
                    // Create select element and listener
                    var select = $(
                            '<select class="form-select form-select-sm"><option disabled selected hidden value="">Filter</option><option value=""></option></select>'
                        )
                        .appendTo($(column.header()).empty())
                        .on('change', function() {
                            column
                                .search($(this).val(), {
                                    exact: true
                                })
                                .draw();
                        });
                    // Add list of options
                    column
                        .data()
                        .unique()
                        .sort()
                        .each(function(d, j) {
                            select.append(
                                '<option value="' + d + '">' + d + '</option>'
                            );
                        });
                });
                this.api().columns([2, 6, 7]).every(function() {
                    var column = this;
                    // Create input text element and listener
                    var select = $(
                            '<input type="text" placeholder="Search" class="form-control form-control-sm"/>'
                        )
                        .appendTo($(column.header()).empty())
                        .on('keyup', function() {
                            column
                                .search($(this).val())
                                .draw();
                        });
                });
            }
        }

        $('#datatablesSimpleAdminDaftar').DataTable(optionsAdminDaftar);
    </script>

    @include('components.modalKontakMitra')
@endsection
