<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{$title}}


        </x-slot>
        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.1.0/fullcalendar.css" /> --}}
            <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment-with-locales.min.js"></script>

            <script src="https://code.jquery.com/jquery-2.1.4.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.1.0/fullcalendar.js"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            <link rel="stylesheet" href="{{asset('plugins/fullcalendar/fullcalendar.min.css')}}">
            @vite(['resources/scss/light/plugins/fullcalendar/custom-fullcalendar.scss'])
            @vite(['resources/scss/light/assets/components/modal.scss'])

            @vite(['resources/scss/dark/plugins/fullcalendar/custom-fullcalendar.scss'])
            @vite(['resources/scss/dark/assets/components/modal.scss'])
            <!--  END CUSTOM STYLE FILE  -->
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->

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
                {{-- <script src="{{asset('plugins/fullcalendar/custom-fullcalendar.js')}}"></script> --}}

                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>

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