<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Dashboard
        </x-slot>
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            <link type="text/css" rel="stylesheet" href="{{ asset('fontawesome-free-6.4.2-web/css/all.min.css') }}">
            <link rel="stylesheet" href="{{asset('plugins/apex/apexcharts.css')}}">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            @vite(['resources/scss/light/assets/elements/alert.scss'])
            @vite(['resources/scss/dark/assets/elements/alert.scss'])
            <link rel="stylesheet" href="build/assets/search.fa396602.css">
            </x-slot>

            <x-widgets.breadcumb :titles="$titles = [ route('sales') =>'Sites','#' =>'Simple']" />

            <div class="row layout-top-spacing">
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> Anda berhasil login
                    </x-slot:message>
                </x-widgets.alert>



                <div class="col-md-12">
                    <x-widgets.card-primary title="Selamat Datang">
                        <p class="mb-0">
                            {{-- @role('dosen')
                            {{ auth()->user()->name }}, anda saat ini Login Sebagai Dosen
                            @endrole --}}
                            @if (auth()->user()->hasRole('dosen') && auth()->user()->hasRole('kaprodi'))
                                {{ auth()->user()->name }}, anda saat ini Login sebagai Dosen dan Ketua Prodi
                            @elseif (auth()->user()->hasRole('dosen'))
                                {{ auth()->user()->name }}, anda saat ini Login sebagai Dosen
                            @endif
                            @role('administrator')
                            {{ auth()->user()->name }}, anda saat ini Login Sebagai Admin
                            @endrole
                            @role('superadministrator')
                            {{ auth()->user()->name }}, anda saat ini Login Sebagai Super Admin
                            @endrole
                            @role('kabag')
                            {{ auth()->user()->name }}, anda saat ini Login Sebagai Kepala Bagian
                            @endrole
                            @role('mahasiswa')
                            {{ auth()->user()->name }}, anda saat ini Login Sebagai Mahasiswa
                            @endrole
                            @role('kalab')
                            {{ auth()->user()->name }}, anda saat ini Login Sebagai Kepala Bagian
                            @endrole
                            @role('wadek')
                            {{ auth()->user()->name }}, anda saat ini Login Sebagai Wakil Dekan
                            @endrole
                            @role('operator-akademik')
                            {{ auth()->user()->name }}, anda saat ini Login
                            Sebagai Operator Akademik
                            @endrole
                            @role('tata-usaha')
                            {{ auth()->user()->name }}, anda berhasil Login Sebagai Tata Usaha
                            @endrole
                        </p>
                    </x-widgets.card-primary>
                </div>
            </div>


            <x-slot:footerFiles>
                <script src="{{asset('plugins/apex/apexcharts.min.js')}}"></script>


                <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
                <script type="text/javascript">

                </script>
                </x-slot>

</x-base-layout>