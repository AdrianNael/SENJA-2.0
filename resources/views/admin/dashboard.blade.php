@extends('layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Dashboard</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <figure id="geoChart"></figure>
            </div>
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div>
                    <input type="radio" class="btn-check" name="options" id="option-1" autocomplete="off" checked onclick="jenisMitraLingkupBasedChart()">
                    <label class="btn btn-outline-secondary" for="option-1"><b>Chart 1</b></label>

                    <input type="radio" class="btn-check" name="options" id="option-2" autocomplete="off" onclick="yearsBasedChart()">
                    <label class="btn btn-outline-secondary" for="option-2"><b>Chart 2</b></label>

                    <input type="radio" class="btn-check" name="options" id="option-3" autocomplete="off" onclick="totalDocChart()">
                    <label class="btn btn-outline-secondary" for="option-3"><b>Chart 3</b></label>
                </div>
                <hr/>
                <div class="chart-container">
                    <figure id="Chart"></figure>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4>Kerja Sama yang Akan Berakhir</h4>
                <div class="table-responsive">
                    <table class="table-striped datatable-table-dashboard" id="datatablesSimpleDashboard">
                        <thead>
                            <tr>
                                <th scope="col">No.</th>
                                <th scope="col">Dokumen</th>
                                <th scope="col">Tanggal Selesai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dueKerjasama as $due)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div style="opacity: 60%">{{ $due->nomor_dokumen }}</div>
                                        <div class="py-2">{{ $due->judul_dokumen }}</div>
                                        <a href="{{ route("senja.renew", $due) }}" class="btn btn-sm btn-primary px-3 mt-2" >
                                            Renew <i class="fa-solid fa-angles-right"></i>
                                        </a>
                                        <button disabled class="btn btn-secondary mt-2 mx-1" id="btn-tipe-dashboard">{{ $due->tipeKerjasama->nama }}</button>
                                    </td>
                                    <td data-order={{ Carbon\Carbon::parse($due->tgl_selesai)->timestamp }}>
                                        {{ Carbon\Carbon::parse($due->tgl_selesai)->format('d-m-Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Highchart & Map --}}
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/maps/modules/map.js"></script>
    <script src="https://code.highcharts.com/maps/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/maps/modules/accessibility.js"></script>

    {{-- Simple Datatable --}}
    <script src="/js/datatables-simple-demo.js"></script>

    <script>
        document.title = "{{ $titlePage }}";

        var namaJenisMitra                  = @json($namaJenisMitra);
        var totalDocPerYear                 = @json($totalDocPerYear);
        var totalInternationalLingkupBased  = @json($totalInternationalLingkupBased);
        var totalNationalLingkupBased       = @json($totalNationalLingkupBased);
        var negaraKerjasama                 = @json($negaraKerjasama);
        var totalDocNational                = @json($totalDocNational);
        var totalDocInternational           = @json($totalDocInternational);
    </script>

    <script src="/js/yearsBasedChart.js"></script>
    <script src="/js/jenisMitraLingkupBasedChart.js"></script>
    <script src="/js/columnChart.js"></script>
    <script src="/js/geoChart.js"></script>

    <script>
        jenisMitraLingkupBasedChart()
    </script>

@endsection
