@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Kerja Sama Baru</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item">Daftar Kerja Sama</li>
            <li class="breadcrumb-item active">Kerja Sama Baru</li>
        </ol>
        <form action="{{ route('senja.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        {{-- kolom input info dokumen --}}
                        <div class="col-md-6">
                            {{-- input judul --}}
                            <div class="form-group mb-3">
                                <label class="font-weight-bold required">JUDUL</label>
                                <input type="text" class="form form-control @error('judul') is-invalid @enderror"
                                    name="judul" value="{{ old('judul') }}" placeholder="Masukkan Judul Dokumen">

                                <!-- error message untuk judul -->
                                @error('judul')
                                    <div class="alert alert-danger mt-2 judul">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- input tipe kerja sama --}}
                            <div class="form-group mb-3">
                                <label for="tipe" class="font-weight-bold required">TIPE KERJA SAMA</label>
                                <select id="tipe" name="tipe"
                                    class="form form-select @error('tipe') is-invalid @enderror"
                                    value="{{ old('tipe') }}">
                                    <option disabled selected>Pilih Tipe Kerja Sama</option>
                                    @foreach ($tipes as $tipe)
                                        <option value={{ $tipe->id }} @if (old('tipe') == $tipe->id) selected @endif>
                                            {{ $tipe->nama }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- error message untuk tipe dokumen -->
                                @error('tipe')
                                    <div class="alert alert-danger mt-2 tipe">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- input nilai kontrak --}}
                            <div class="form-group mb-3">
                                <label for="nilai_kontrak" class="font-weight-bold">NILAI KONTRAK</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number"
                                        class="form form-control @error('nilai_kontrak') is-invalid @enderror"
                                        name="nilai_kontrak" id="nilai_kontrak" value="{{ old('nilai_kontrak') }}"
                                        placeholder="Masukkan Nilai Kontrak">
                                </div>

                                <!-- error message untuk nilai kontrak -->
                                @error('nilai_kontrak')
                                    <div class="alert alert-danger mt-2 nilai_kontrak">
                                        {{-- Nilai Kontrak diperlukan --}}
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- kolom input narahubung --}}
                        <div class="col-md-6">
                            {{-- input lingkup kerja --}}
                            <div class="form-group mb-3">
                                <label for="lingkup" class="font-weight-bold required">LINGKUP KERJA</label>
                                <select id="lingkup" name="lingkup"
                                    class="form form-select @error('lingkup') is-invalid @enderror">
                                    <option disabled selected>Pilih Lingkup Kerja</option>
                                    @foreach ($lingkups as $lingkup)
                                        <option value={{ $lingkup->id }} @if (old('lingkup') == $lingkup->id) selected @endif>
                                            {{ $lingkup->nama }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- error message untuk lingkup kerja -->
                                @error('lingkup')
                                    <div class="alert alert-danger mt-2 lingkup">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- input negara --}}
                            <div class="form-group mb-3">
                                <label for="negara" class="font-weight-bold required">NEGARA</label>
                                <select id="negara" name="negara"
                                    class="form form-select select2 @error('negara') is-invalid @enderror">
                                    <option disabled selected>Pilih Asal Negara</option>
                                    @foreach ($negaras as $negara)
                                        <option value={{ $negara->id }}
                                            @if (old('negara') == $negara->id) selected @endif>
                                            {{ $negara->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- error message untuk negara -->
                                @error('negara')
                                    <div class="alert alert-danger mt-2 negara">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- upload file dokumen --}}
                            <div class="form-group mb-3">
                                <label class="font-weight-bold required">UPLOAD DOKUMEN</label><span
                                    style="opacity: 65%; font-size: 12px;"> (.pdf, .doc, .docx)</span>
                                <input type="file" class="form-control @error('file') is-invalid @enderror"
                                    name="file[]" accept=".pdf, .doc, .docx" multiple>

                                <!-- error message untuk upload file dokumen -->
                                @error('file')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <!-- error message untuk jenis file dokumen -->
                                @error('file.*')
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
                    {{-- input mitra --}}
                    <div class="form-group mb-3">
                        <label for="mitra" class="font-weight-bold mb-2 required">MITRA</label>
                        <select id="mitra" name="mitra[]" class="form-select select2" multiple>
                            <option disabled>Pilih Mitra</option>
                            @foreach ($mitras as $mitra)
                                <option value="{{ $mitra->id }}">{{ $mitra->nama }}</option>
                            @endforeach
                            <option value="other">Others</option>
                        </select>

                        <!-- field tambahan  -->
                        <div id="otherMitraWrapper" class="mt-2" style="display: none;">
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

                        <!-- error message untuk mitra -->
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
                    <div class="form-group mb-2">
                        <input class="form-check-input" type="checkbox" name="CheckDocumentRelation"
                            id="CheckDocumentRelation">
                        <label class="form-check-label" for="CheckDocumentRelation">
                            Apakah ada hubungan dengan dokumen kerja sama lain ?
                        </label>
                    </div>
                    <div id="DocumentRelation"></div>
                    <hr>
                    <div class="d-grid gap-2 py-2 d-md-flex justify-content-md-end">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">KEMBALI</a>
                        <button type="submit" class="btn btn-primary me-3">SAVE</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" crossorigin="anonymous"></script>
    <script src="{{ URL::asset('js/form.js') }}"></script>
    <script src="{{ URL::asset('js/refreshSelection.js') }}"></script>

    <script>
        document.title = "{{ $title }}";

        var i = 1;

        // Jika halaman refresh setelah validasi dan mengisi kolom input yang memiliki alert,
        // alert message akan dihilangkan setelah dikasih input atau mengubah input
        if (sessionStorage.getItem("pageRefreshed")) {

            $('.form').change(function() {
                $(this).removeClass('is-invalid');
                $('.' + $(this).attr('name')).remove();
            })
        }

        $("#CheckDocumentRelation").change(function() {
            if (this.checked) {
                $("#DocumentRelation").append(
                    '<select class="form-control select2" name="relasi_dokumen" id="SelectDocumentRelation"></select>'
                );

                $("#SelectDocumentRelation").append(
                    `@foreach ($data_kerjasama as $item)
                        <option value={{ $item->id }}>{{ $item->judul_dokumen }}</option>
                    @endforeach`
                );

                refreshSelect();
            } else {
                $("#DocumentRelation").empty();
            }
        });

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
