<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{$title}}


        </x-slot>
        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}" />

            {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.1.0/fullcalendar.css" /> --}}
            <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment-with-locales.min.js"></script>

            <script src="https://code.jquery.com/jquery-2.1.4.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.1.0/fullcalendar.js"></script>

            <!--  BEGIN CUSTOM STYLE FILE  -->
            <link rel="stylesheet" href="{{asset('plugins/fullcalendar/fullcalendar.min.css')}}">
            @vite(['resources/scss/light/plugins/fullcalendar/custom-fullcalendar.scss'])
            @vite(['resources/scss/light/assets/components/modal.scss'])

            @vite(['resources/scss/dark/plugins/fullcalendar/custom-fullcalendar.scss'])
            @vite(['resources/scss/dark/assets/components/modal.scss'])
            <!--  END CUSTOM STYLE FILE  -->
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->
            <div class="row layout-top-spacing">

            </div>
            @include('mahasiswa.Modal.peminjaman')
            <div class="d-flex justify-content-left">
                <button class="btn btn-outline-success btn-lg badge-light-success" style="color: aqua" type="button" data-bs-toggle="modal" data-bs-target="#peminjaman">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>

                </button>



            </div>
            <div class="row layout-top-spacing layout-spacing" id="cancel-row">
                <div class="col-xl-12 col-lg-12 col-md-12">
                    <div class="calendar-container">
                        <div class="calendar"></div>
                    </div>
                </div>
            </div>
            <!-- Modal -->



            <!--  BEGIN CUSTOM SCRIPTS FILE  -->
            <x-slot:footerFiles>



                <script src="{{asset('plugins/fullcalendar/fullcalendar.min.js')}}"></script>
                <script src="{{asset('plugins/uuid/uuid4.min.js')}}"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>

                {{-- <script src="{{asset('plugins/fullcalendar/custom-fullcalendar.js')}}"></script> --}}

                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>
<script>
    function refresh() {
        setTimeout(function() {
            location.reload()
        }, 1900);
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Date variable
        var newDate = new Date();

        /** 
         * 
         * @getDynamicMonth() fn. is used to validate 2 digit number and act accordingly 
         * 
         */
        function getDynamicMonth() {
            getMonthValue = newDate.getMonth();
            _getUpdatedMonthValue = getMonthValue + 1;
            if (_getUpdatedMonthValue < 10) {
                return `0${_getUpdatedMonthValue}`;
            } else {
                return `${_getUpdatedMonthValue}`;
            }
        }

        // Modal Elements
        var getModalTitleEl = document.querySelector('#event-title');
        var getModalruangEl = document.querySelector('#event-ruang');
        var getModalStartDateEl = document.querySelector('#event-start-date');
        var getModalEndDateEl = document.querySelector('#event-end-date');
        var getModalAddBtnEl = document.querySelector('.btn-add-event');
        var getModalUpdateBtnEl = document.querySelector('.btn-update-event');
        var calendarsEvents = {
            mata_kuliah: 'warning',
            peminjaman: 'primary',
            Important: 'danger',
            Travel: 'warning',
        }

        // Calendar Elements and options
        var calendarEl = document.querySelector('.calendar');

        var checkWidowWidth = function() {
            if (window.innerWidth <= 1199) {
                return true;
            } else {
                return false;
            }
        }

        var calendarHeaderToolbar = {
            left: 'prev next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        }
        var calendarEventsList = [
            @foreach($events as $event) {
                id: '{{$event->id}}',
                title: '{{$event->nama_makul.',
                '.'
                Ruangan: '. $event->nama_ruangan .',
                '.'
                Kode Ruangan: '. $event->kode_ruangan}}',
                startTime: '{{$event->jam_mulai}}',
                endTime: '{{ $event->jam_selesai }}',
                extendedProps: {
                    calendar: 'mata_kuliah'
                },
                daysOfWeek: ['{{$event->hari}}']
            },
            @endforeach
            @foreach($peminjaman as $event) {
                id: '{{$event->id}}',
                title: '{{$event->user->name . ',
                Ruangan: ' . $event->ruangan->nama_ruangan . ',
                Kode Ruangan: ' . $event->ruangan->kode_ruangan}}',
                start: '{{$event->mulai}}',
                end: '{{ $event->selesai }}',
                extendedProps: {
                    calendar: 'peminjaman'
                }
            },
            @endforeach

        ]

        // Calendar Select fn.


        // Activate Calender    
        var calendar = new FullCalendar.Calendar(calendarEl, {
            selectable: true,
            height: checkWidowWidth() ? 900 : 1052,
            initialView: checkWidowWidth() ? 'listWeek' : 'dayGridMonth',
            initialDate: `${newDate.getFullYear()}-${getDynamicMonth()}-07`,
            headerToolbar: calendarHeaderToolbar,
            events: calendarEventsList,
            unselect: function() {
                console.log('unselected')
            },
            eventClassNames: function({
                event: calendarEvent
            }) {
                const getColorValue = calendarsEvents[calendarEvent._def.extendedProps.calendar];
                return [
                    // Background Color
                    'event-fc-color fc-bg-' + getColorValue
                ];
            },
            eventClick: function(info) {
                alert('Nama: ' + info.event.title + '\nJam Mulai: ' + info.event.start + '\nJam Selesai: ' + info.event.end);


                // change the border color just for fun
                info.el.style.borderColor = 'red';
            }

        });


        // Update Event


        // Calendar Renderation
        calendar.render();

        // var myModal = new bootstrap.Modal(document.getElementById('exampleModal'))
        // var modalToggle = document.querySelector('.fc-addEventButton-button ')


    });
</script>