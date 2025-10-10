@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Edit Kerja Sama</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item">Daftar Kerja Sama</li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
        <form action="{{ route('senja.update', $kerjasama->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        {{-- kolom input dokumen --}}

                        <div class="col-md-6">
                            {{-- input judul --}}
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">JUDUL</label>
                                <input type="text" class="form-control @error('judul') is-invalid @enderror"
                                    name="judul" value="{{ $kerjasama->judul_dokumen }}"
                                    placeholder="Masukkan Judul Dokumen">

                                <!-- error message untuk judul -->
                                @error('judul')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- input nomor dokumen --}}
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">NOMOR DOKUMEN</label>
                                <input type="text" class="form-control @error('no_dokumen') is-invalid @enderror"
                                    name="no_dokumen" value="{{ $kerjasama->nomor_dokumen }}"
                                    placeholder="Masukkan Nomor Dokumen">

                                <!-- error message untuk nomor dokumen -->
                                @error('no_dokumen')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- input tipe kerjasama --}}
                            <div class="form-group mb-3">
                                <label for="tipe" class="font-weight-bold">TIPE KERJASAMA</label>
                                <select id="tipe" name="tipe" class="form-select">
                                    <option disabled selected>Pilih Tipe Kerja Sama</option>
                                    @foreach ($tipes as $tipe)
                                        <option value={{ $tipe->id }} @if ($kerjasama->tipe_kerjasama_id == $tipe->id) selected @endif>
                                            {{ $tipe->nama }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- error message untuk tipe kerjasama -->
                                @error('tipe')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- input nilai kontrak --}}
                            <div class="form-group mb-3">
                                <label for="nilai_kontrak" class="font-weight-bold">NILAI KONTRAK</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('nilai_kontrak') is-invalid @enderror"
                                        name="nilai_kontrak" id="nilai_kontrak" value="{{ $kerjasama->nilai_kontrak }}"
                                        placeholder="Masukkan Nilai Kontrak">
                                </div>

                                <!-- error message untuk nilai kontrak -->
                                @error('nilai_kontrak')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- input status kerjasama --}}
                            <div class="form-group mb-3">
                                <label for="status" class="font-weight-bold">STATUS KERJASAMA</label>
                                <select id="status" name="status" class="form-select">
                                    <option disabled selected>Pilih Status Kerja Sama</option>
                                    @foreach ($statuss as $status)
                                        <option value={{ $status->id }}
                                            @if ($kerjasama->status_kerjasama_id == $status->id) selected @endif>
                                            {{ $status->nama }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- error message untuk tipe kerjasama -->
                                @error('status')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                        </div>

                        {{-- kolom input narahubung --}}
                        <div class="col-md-6">

                            {{-- input lingkup kerja --}}
                            <div class="form-group mb-3">
                                <label for="lingkup" class="font-weight-bold">LINGKUP KERJA</label>
                                <select id="lingkup" name="lingkup" class="form-select">
                                    <option disabled selected>Pilih Lingkup Kerja </option>
                                    @foreach ($lingkups as $lingkup)
                                        <option value={{ $lingkup->id }}
                                            @if ($kerjasama->lingkup_kerja_id == $lingkup->id) selected @endif>
                                            {{ $lingkup->nama }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- error message untuk lingkup kerja -->
                                @error('lingkup')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- input negara --}}
                            <div class="form-group mb-3">
                                <label for="negara" class="font-weight-bold">NEGARA</label>
                                <select id="negara" name="negara" class="form-select select2">
                                    <option disabled selected>Pilih Asal Negara</option>
                                    @foreach ($negaras as $negara)
                                        <option value={{ $negara->id }}
                                            @if ($kerjasama->negara_id == $negara->id) selected @endif>
                                            {{ $negara->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- error message untuk negara -->
                                @error('negara')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- input tgl mulai --}}
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">TANGGAL MULAI KERJASAMA</label>
                                <input type="date" class="form-control @error('tgl_mulai') is-invalid @enderror"
                                    name="tgl_mulai" value="{{ $kerjasama->tgl_mulai }}">

                                <!-- error message untuk tgl mulai -->
                                @error('tgl_mulai')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- input tgl selesai --}}
                            <div class="form-group mb-3">
                                <label class="font-weight-bold">TANGGAL SELESAI KERJASAMA</label>
                                <input type="date" class="form-control @error('tgl_selesai') is-invalid @enderror"
                                    name="tgl_selesai" value="{{ $kerjasama->tgl_selesai }}">

                                <!-- error message untuk tgl selesai -->
                                @error('tgl_selesai')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    {{-- Input Mitra --}}
                    <div class="form-group mb-3">
                        <label for="mitra" class="font-weight-bold mb-2">MITRA</label>

                        <select id="mitra" name="mitra[]" class="form-select select2" multiple>
                            <option disabled>Pilih Mitra</option>
                            @foreach ($mitras as $mitra)
                                <option value="{{ $mitra->id }}"
                                    {{ $kerjasama->mitra->contains('id', $mitra->id) ? 'selected' : '' }}>
                                    {{ $mitra->nama }}
                                </option>
                            @endforeach
                            <option value="other">Others</option>
                        </select>

                        <!-- Field tambahan jika pilih "Others" -->
                        <div id="otherMitraWrapper" class="mt-2" style="display:none;">
                            <!-- Input nama mitra lain -->
                            <input type="text" id="otherMitra" name="other_mitra" class="form-control mb-2"
                                placeholder="Masukkan nama mitra lain">

                            <!-- Pilih jenis mitra -->
                            <select class="form-select" id="jenisMitraBaru" name="jenis_mitra_baru">
                                <option disabled selected>Pilih jenis mitra</option>
                                @foreach ($jenisMitra as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Error message untuk mitra -->
                        @error('mitra')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <hr>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="narahubung">
                        <a class="btn btn-success btn-add mb-1">Tambah Narahubung</a>
                        @foreach ($kerjasama->employee as $pic)
                            {{-- input nama narahubung --}}
                            <div class="form-group mb-2 pic{{ $loop->iteration }}">
                                <label for="namaNarahubung" class="font-weight-bold">NARAHUBUNG</label>
                                <span id="span{{ $loop->iteration }}" style="display: none">
                                    <button type="button" class="btn btn-sm btn-danger btn-rmv float-end"
                                        data-order="{{ $loop->iteration }}">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </span>
                                <select name="namaNarahubung[]" class="form-control select2"
                                    data-order="{{ $loop->iteration }}">
                                    <option selected disabled>Select an item</option>
                                    @foreach ($employees as $employee)
                                        <option value={{ $employee->id }}
                                            @if ($employee->id == $pic->id) selected @endif>{{ $employee->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- input nomor telepon narahubung --}}
                            <div class="form-group mb-2 pic{{ $loop->iteration }}">
                                <label class="font-weight-bold">Nomor Telepon</label>
                                <input readonly type="text" name="no_telp_narahubung[]" class="form-control-plaintext"
                                    id="no_telp_narahubung{{ $loop->iteration }}" value={{ $pic->phone }}
                                    placeholder="08XXXXXXXXXX">
                            </div>

                            {{-- input email narahubung --}}
                            <div class="form-group mb-4 pic{{ $loop->iteration }}">
                                <label class="font-weight-bold">Email</label>
                                <input readonly type="email" name="email_narahubung[]" class="form-control-plaintext"
                                    id="email_narahubung{{ $loop->iteration }}" value={{ $pic->email }}
                                    placeholder="someone123@example.com">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="form-group mb-2">
                        <input class="form-check-input" type="checkbox" name="CheckDocumentRelation"
                            id="CheckDocumentRelation" @if ($kerjasama->parent_id) checked @endif>
                        <label class="form-check-label" for="CheckDocumentRelation">
                            Apakah ada hubungan dengan dokumen kerja sama lain ?
                        </label>
                    </div>
                    <div id="DocumentRelation">
                        @if ($kerjasama->parent_id)
                            <select class="form-control select2" name="relasi_dokumen" id="SelectDocumentRelation">
                                @foreach ($data_kerjasama as $item)
                                    <option value={{ $item->id }} @if ($item->id == $kerjasama->parent_id) selected @endif>
                                        {{ $item->judul_dokumen }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                    <hr>
                    <div class="d-grid gap-2 py-2 d-md-flex justify-content-md-end">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">KEMBALI</a>
                        <button type="submit" class="btn btn-primary me-3">SAVE</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ URL::asset('js/form.js') }}"></script>
    <script>
        document.title = "{{ $title }}";

        // Mengambil jumlah PIC dari kerjasama yang telah dibuat untuk button add
        var i = {{ $kerjasama->employee->count() }};

        // Jika halaman refresh, akan mengulangi proses tambah atau hapus narahubung sebelum halaman refresh
        if (sessionStorage.getItem("pageRefreshed")) {

            if (@json(old('namaNarahubung'))) {
                let aIteration = @json(old('namaNarahubung')).length;

                for (i; i < aIteration;) {
                    i++

                    $(".narahubung").append(
                        '<div class="form-group mb-2 pic' + i +
                        '"><label for="namaNarahubung" class="font-weight-bold">NARAHUBUNG LAIN</label>' +
                        '<button type="button" class="btn btn-sm btn-danger btn-rmv float-end" data-order="' + i +
                        '"><i class="fa-solid fa-trash"></i></button>' +
                        '<select name="namaNarahubung[]" class="form-control select2" data-order="' + i +
                        '" id="namaNarahubung' + i +
                        '" ><option selected disabled>--- Pilih Narahubung ---</option>@foreach ($employees as $employee)<option value={{ $employee->id }}>{{ $employee->nama }}</option>@endforeach</select></div>{{-- input nomor telepon narahubung --}}<div class="form-group mb-2 pic' +
                        i +
                        '"><label class="font-weight-bold">Nomor Telepon</label><input readonly type="text" class="form-control-plaintext" name="no_telp_narahubung[]" id="no_telp_narahubung' +
                        i +
                        '" placeholder="08XXXXXXXXXX"></div>{{-- input email narahubung --}}<div class="form-group mb-4 pic' + i +
                        '"><label class="font-weight-bold">Email</label><input readonly type="email" class="form-control-plaintext" name="email_narahubung[]" id="email_narahubung' +
                        i +
                        '" placeholder="someone123@example.com"></div>'
                    );

                    var narahubung = @json(old('namaNarahubung'));
                    var noTelp = @json(old('no_telp_narahubung'));
                    var email = @json(old('email_narahubung'));

                    console.log(@json(old('namaNarahubung')));
                    console.log(@json(old('no_telp_narahubung')));
                    console.log(@json(old('email_narahubung')));

                    // Mengembalikan input pada narahubung
                    narahubung.forEach(function(value, j) {
                        $('#namaNarahubung' + (j + 1)).val(value);
                    });

                    noTelp.forEach(function(value, j) {
                        $('#no_telp_narahubung' + (j + 1)).val(value);
                    });

                    email.forEach(function(value, j) {
                        $('#email_narahubung' + (j + 1)).val(value);
                    });
                }

                for (i; i > aIteration;) {
                    $("div.pic" + i).remove();
                    i--;
                }
            }
        }

        // Memunculkan tombol hapus narahubung, kecuali untuk narahubung pertama
        $("span").not(document.getElementById("span1")).removeAttr("style");

        $(".btn-add").click(function() {
            i++;
            $(".narahubung").append(
                '<div class="form-group mb-2 pic' + i +
                '"><label for="namaNarahubung" class="font-weight-bold">NARAHUBUNG</label>' +
                '<button type="button" class="btn btn-sm btn-danger btn-rmv float-end" data-order="' + i +
                '"><i class="fa-solid fa-trash"></i></button>' +
                '<select name="namaNarahubung[]" class="form-control select2" data-order="' + i +
                '" id="namaNarahubung' + i +
                '" ><option selected disabled>--- Pilih Narahubung ---</option>@foreach ($employees as $employee)<option value={{ $employee->id }}>{{ $employee->nama }}</option>@endforeach</select></div>{{-- input nomor telepon narahubung --}}<div class="form-group mb-2 pic' +
                i +
                '"><label class="font-weight-bold">Nomor Telepon</label><input readonly type="text" class="form-control-plaintext" name="no_telp_narahubung[]" id="no_telp_narahubung' +
                i +
                '" placeholder="08XXXXXXXXXX"></div>{{-- input email narahubung --}}<div class="form-group mb-4 pic' + i +
                '"><label class="font-weight-bold">Email</label><input readonly type="email" class="form-control-plaintext" name="email_narahubung[]" id="email_narahubung' +
                i +
                '" placeholder="someone123@example.com"></div>'
            );
            refreshSelect();
            sessionStorage.setItem('appendIteration', i);
        });

        $("#CheckDocumentRelation").change(function() {
            if (this.checked) {
                $("#DocumentRelation").append(
                    '<select class="form-control select2" name="relasi_dokumen" id="SelectDocumentRelation"></select>'
                );

                $("#SelectDocumentRelation").append(
                    `@foreach ($data_kerjasama as $item)
                        <option value={{ $item->id }} @if ($item->id == $kerjasama->parent_id) selected @endif>{{ $item->judul_dokumen }}</option>
                    @endforeach`
                );

                refreshSelect();
            } else {
                $("#DocumentRelation").empty();
            }
        });

        sessionStorage.setItem('appendIteration', i);
        sessionStorage.setItem('pageRefreshed', true);
    </script>

    <script>
        $(document).ready(function() {
            $('#mitra').on('change', function() {
                let selected = $(this).val(); // ambil semua nilai yang dipilih

                if (selected && selected.includes('other')) {
                    $('#otherMitraWrapper').slideDown(); // tampilkan dengan animasi
                } else {
                    $('#otherMitraWrapper').slideUp(); // sembunyikan
                    $('#otherMitra').val(''); // kosongkan input
                    $('#jenisMitraBaru').val('').trigger('change'); // reset select jenis mitra
                }
            });
        });
    </script>

@endsection
