@extends('user.layout')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Informasi</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Informasi</li>
        </ol>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h3 class="mb-4">Pedoman</h3>
                <hr/>
                <div class="row">
                    <div class="col-md">
                        <ul>
                            @foreach ($pedoman as $form)
                                <li><a href={{ route("downloadDokumen",Crypt::encryptString($form->id)) }} target="_blank" rel="noopener noreferrer">{{ $form->nama }}</a></li>
                                @if($loop->iteration % 5 === 0)
                                    </ul></div><div class="col-md"><ul>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h3 class="mb-4">Peraturan</h3>
                <hr/>
                <div class="row">
                    <div class="col-md">
                        <ul>
                            @foreach ($peraturan as $form)
                                <li><a href={{ route("download",$form->url) }} target="_blank" rel="noopener noreferrer">{{ $form->nama }}</a></li>
                                @if($loop->iteration % 5 === 0)
                                    </ul></div><div class="col-md"><ul>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h3 class="mb-4">SOP</h3>
                <hr/>
                <div class="row">
                    <div class="col-md">
                        <ul>
                            @foreach ($sop as $form)
                                <li><a href={{ route("download",$form->url) }} target="_blank" rel="noopener noreferrer">{{ $form->nama }}</a></li>
                                @if($loop->iteration % 5 === 0)
                                    </ul></div><div class="col-md"><ul>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h3 class="mb-4">Template</h3>
                <hr>
                <div class="row">
                    <div class="col-md">
                        <ul>
                            @foreach ($template as $form)
                                <li><a href={{ route("download",$form->url) }} target="_blank" rel="noopener noreferrer">{{ $form->nama }}</a></li>
                                @if($loop->iteration % 5 === 0)
                                    </ul></div><div class="col-md"><ul>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap5@6.1.15/index.global.min.js" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.min.js"></script>
    <script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>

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

        document.addEventListener('DOMContentLoaded', function () {
            var calendar = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendar, {
                themeSystem: 'bootstrap5',
                aspectRatio: 1.8,
                dayMaxEvents: true, // allow "more" link when too many events in one day
                displayEventEnd: true,
                eventDidMount: function(info) {
                    // tooltips
                    tippy(info.el, {
                        content: info.event.title,
                        theme: 'light',
                        followCursor: 'horizontal',
                    });
                },

                eventTimeFormat: { // like '14:30'
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },
                events: @json($events)
            });
            calendar.render();

            document.getElementById("sidebarToggle").addEventListener("click", function () {
                calendar.updateSize()
            })
        });

    </script>

@endsection
