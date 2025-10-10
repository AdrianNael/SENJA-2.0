@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Request Kerjasama</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Request Kerjasama</li>
        </ol>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table-striped datatable-table-index" id="datatablesSimpleAdminRequest">
                        <thead>
                            <tr>
                                <th scope="col">Judul</th>
                                <th scope="col">Lingkup</th>
                                <th scope="col">Mitra</th>
                                <th scope="col">Kontak Mitra</th>
                                <th scope="col">Negara</th>
                                <th scope="col">Tipe Kerjasama</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kerjasamas as $kerjasama)
                                <tr>
                                    <td>
                                        <div>
                                            {{ $kerjasama->judul_dokumen }}
                                        </div>
                                        <a href="{{ route('senja.show', $kerjasama->id) }}"
                                            class="btn btn-sm btn-primary px-3 mt-2">
                                            Detail <i class="fa-solid fa-angles-right"></i>
                                        </a>
                                    </td>
                                    <td>{{ $kerjasama->lingkupKerja->nama }}</td>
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
                                    <td>
                                        <select name="status_dokumen" data-id={{ $kerjasama->id }}
                                            class="form-select status-dokumen">
                                            @foreach ($statusDokumen as $status)
                                                <option value={{ $status->id }}
                                                    @if ($status->id == $kerjasama->status_dokumen_id) selected @endif>{{ $status->nama }}
                                                </option>
                                            @endforeach
                                        </select>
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

    @include('components.modalKontakMitra')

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
                title: " ERROR ",
                text: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 3000
            });
        @endif

        $(document).ready(function() {
            var valPrev;
            var state = true;
            $(document).on('focusin', ".status-dokumen", function() {
                valPrev = $(this).val();
            }).on("change", ".status-dokumen", function(e) {
                e.preventDefault();

                let select = $(this);
                let id = $(this).data("id");
                let newStatus = $(this).val();
                let token = $("meta[name='csrf-token']").attr("content");

                if (newStatus == 6) {
                    swal.fire({
                        title: "Peringatan",
                        text: "Apakah benar sudah lengkap semua ?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Ya, sudah",
                        cancelButtonText: "Belum",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: `/update_status_dokumen/${id}`,
                                type: "PUT",
                                data: {
                                    "newStatus": newStatus,
                                    "_token": token
                                },
                                xhr: function() {
                                    var xhr = $.ajaxSettings.xhr();
                                    xhr.upload.onprogress = function(e) {
                                        swal.fire({
                                            html: '<h4>Tunggu Sebentar...</h4>',
                                            allowOutsideClick: false,
                                            allowEscapeKey: false,
                                        })
                                        Swal.showLoading()
                                    };
                                    return xhr;
                                },
                                success: function(response) {

                                    // showing success message
                                    Swal.fire({
                                        icon: 'success',
                                        title: `${response.message}`,
                                        showConfirmButton: false,
                                        timer: 3000
                                    });

                                    // membuat dropdown yang dipilih tidak bisa diklik lagi
                                    select.attr("disabled", true);
                                },
                                error: function(jqXHR, textStatus, errorThrown) {

                                    // showing error message
                                    Swal.fire({
                                        icon: 'error',
                                        title: `Terjadi Kesalahan!`,
                                        showConfirmButton: false,
                                        timer: 3000
                                    });
                                }
                            });
                        } else {
                            $(this).val(valPrev);
                            state = false;
                            $(this).change();
                        }
                    })
                } else if (state) {
                    $.ajax({
                        url: `/update_status_dokumen/${id}`,
                        type: "PUT",
                        data: {
                            "newStatus": newStatus,
                            "_token": token
                        },
                        xhr: function() {
                            var xhr = $.ajaxSettings.xhr();
                            xhr.upload.onprogress = function(e) {
                                swal.fire({
                                    html: '<h4>Tunggu Sebentar...</h4>',
                                    allowOutsideClick: false,
                                    allowEscapKey: false,
                                })
                                Swal.showLoading()
                            };
                            return xhr;
                        },
                        success: function(response) {

                            //show success message
                            Swal.fire({
                                icon: 'success',
                                title: `${response.message}`,
                                showConfirmButton: false,
                                timer: 3000,
                            });
                        },
                        error: function(jqXHR, textStatus, errorThrown) {}
                    });
                }
                state = true;
            });
        })
    </script>
@endsection
