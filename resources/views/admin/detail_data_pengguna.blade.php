<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Detail Data Pengguna
    </x-slot>

    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <x-slot:headerFiles>
        <!--  BEGIN CUSTOM STYLE FILE  -->
        <link rel="stylesheet" href="{{asset('plugins/apex/apexcharts.css')}}">
        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
        @vite(['resources/scss/light/assets/components/list-group.scss'])
        @vite(['resources/scss/light/assets/widgets/modules-widgets.scss'])

        @vite(['resources/scss/dark/assets/components/list-group.scss'])
        @vite(['resources/scss/dark/assets/widgets/modules-widgets.scss'])

        @vite(['resources/scss/light/assets/elements/alert.scss'])
        @vite(['resources/scss/dark/assets/elements/alert.scss'])
   
        @vite(['resources/scss/light/assets/components/modal.scss'])
        <link rel="stylesheet" href="build/assets/search.fa396602.css">
        @vite(['resources/scss/light/assets/components/modal.scss'])
        @vite(['resources/scss/light/assets/apps/contacts.scss'])
        @vite(['resources/scss/light/assets/components/modal.scss'])
        @vite(['resources/scss/light/assets/apps/notes.scss'])
        @vite(['resources/scss/dark/assets/components/modal.scss'])
        @vite(['resources/scss/dark/assets/apps/notes.scss'])
        @vite(['resources/scss/dark/assets/components/modal.scss'])
        @vite(['resources/scss/dark/assets/apps/contacts.scss'])
        @vite(['resources/rtl/scss/light/assets/elements/custom-pagination.scss', 'resources/rtl/scss/dark/assets/elements/custom-pagination.scss']) 

        <!--  END CUSTOM STYLE FILE  -->
    </x-slot>
    <div class="page-meta">
        <nav class="breadcrumb-style-one" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Pengguna</li>
                <li class="breadcrumb-item active" aria-current="page">Detail User</li>
            </ol>
        </nav>
    </div>
    <!-- END GLOBAL MANDATORY STYLES -->
    
    <!-- BREADCRUMB -->

    <h2>Detail User</h2>

                    </div>

    
  
        <div class="col-xl-6 col-lg-5 col-md-8 col-sm-7 filtered-list-search layout-spacing align-self-center">
            <form class="form-inline my-2 my-lg-0" action="{{ url()->current() }}" method="GET">
                <div class="">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="search" class="form-control product-search" id="input-search" placeholder="Nama atau NIM" 
                    name="keyword" value="{{ request()->input('keyword') }}">
                </div>
            </form>
        </div>

        <div id="ct" class="note-container note-grid">
                                
                                <div class="note-item all-notes note-social">
                                    <div class="note-inner-content">
                                        <div class="note-content">
                                            <p class="note-title" data-noteTitle="Meeting with Kelly">Nama: {{$detail_user->nama_lengkap ?? ''}}</p>
                                            <p class="meta-time">Jenis Kelamin: {{$detail_user->jenis_kelamin ?? ''}} <br>
                                                Agama: {{$detail_user->agama ?? ''}} <br>
                                                No Handphone: {{$detail_user->no_hp ?? ''}} <br>
                                                Kota Tinggal: {{$detail_user->kota_tinggal ?? ''}}</p>
                                           
                                            <div class="note-description-content">
                                                <p class="note-description">Alamat: {{$detail_user->alamat ?? ''}}</p>
                                            </div>
                                        </div>
                                       
                                        
                                    </div>
                                </div>

    @foreach ($histori as $y)
    @if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
    @endif @if (session('gagal'))
    <div class="alert alert-danger">
        {{ session('gagal') }}
    </div>
    @endif @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif @if($errors) @foreach ($errors->all() as $gagal)
    <div class="alert alert-danger">{{ $gagal }}</div>
    @endforeach @endif
    <div class="row layout-top-spacing">
        <div class="table-responsive">
            <table
                class="table table-hover"
                style="white-space: nowrap; overflow-x: hidden">
                <thead  style=" text-align: center;">
                    <tr>
                        <th>No</th>
                        <th>Nama Aset</th>
                        <th>Jenis Lap</th>
                        <th>Tanggal Peminjaman</th>                    
                        <th>Tanggal Pengembalian</th>
                        <th>Status Aset</th>
                    </tr>
                </thead>
                <tbody  style=" text-align: center;">
                   
                    <tr>  <td class="py-1" style=" text-align: center;">{{ $loop->iteration }}</td>
                    <td>   {{$y->nama_aset}}</td>
                    <td>   {{$y->nama_lab}}</td>
                    <td> {{\Carbon\Carbon::parse($y->tanggal_pinjam)->translatedFormat('d F Y')}} </td>
                    <td> {{\Carbon\Carbon::parse($y->tanggal_pengembalian)->translatedFormat('d F Y')}} </td>
                    <td>@if ($y->status === "Dikembalikan") <div style="color: green">Dikembalikan @else "No data" @endif</div></td>
                    
                    </tr>
            
            
       
            @endforeach    
                </tbody>
            </table>    
        </div> 
    </div>
   
    <!--  BEGIN CUSTOM SCRIPTS FILE  -->
    <x-slot:footerFiles>
        
        <script src="{{asset('plugins/apex/apexcharts.min.js')}}"></script>
        {{-- <script src="{{asset('plugins/apex/custom-apexcharts.js')}}"></script> --}}
        @vite(['resources/assets/js/widgets/modules-widgets.js'])
        <script
        src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>

    <script type="text/javascript">

        $('.show_confirm').click(function (event) {

            var form = $(this).closest("form");

            var name = $(this).data("name");

            event.preventDefault();

            swal(
                {title: `Apakah yakin untuk hapus data ini?`, text: "Jika data sudah terhapus, tidak bisa dikembalikan.", icon: "warning", buttons: true, dangerMode: true}
            ).then((willDelete) => {

                if (willDelete) {

                    form.submit();

                }

            });

        });
    </script>
    </x-slot>
    <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>