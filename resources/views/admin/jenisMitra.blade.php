@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Jenis Mitra</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Jenis Mitra</li>
        </ol>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div>
                    <button type="button" class="btn btn-primary mb-3" id="jenisMitraBaru"><i class="fa-solid fa-plus"></i> Jenis Mitra Baru</button>
                </div>
                <div class="table-responsive">
                    <table class="table-striped datatable-table-index" id="datatablesSimpleJenisMitra">
                        <thead>
                            <tr>
                                <th scope="col">Jenis Mitra</th>
                                <th scope="col">Status Aktif</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jenisMitra as $item)
                                <tr>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input status" type="checkbox" role="switch" id="flexSwitchCheckDefault" data-id="{{ $item->id }}"
                                            @if ($item->status_aktif == true)
                                                checked
                                            @endif>
                                        </div>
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

    @include('components.modalJenisMitra')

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

        $(document).ready(function() {
            $(document).on("change", ".status", function(e) {
                e.preventDefault();

                let id          = $(this).data("id");
                let token       = $("meta[name='csrf-token']").attr("content");

                $.ajax({
                    url: `/update_status_jenis_mitra/${id}`,
                    type: "PUT",
                    data: {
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
                    success:function(response){

                        //show success message
                        Swal.fire({
                            icon: 'success',
                            title: `${response.message}`,
                            showConfirmButton: false,
                            timer: 1000,
                        });
                    },
                    error:function(e) {
                        // console.log(e.responseJSON.message);
                    }
                });
            })
        });

    </script>

@endsection
