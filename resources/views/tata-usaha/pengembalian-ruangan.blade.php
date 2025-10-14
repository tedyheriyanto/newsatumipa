<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{$title}} 
    </x-slot>

    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <x-slot:headerFiles>
        <!--  BEGIN CUSTOM STYLE FILE  -->
        <!--  END CUSTOM STYLE FILE  -->
    </x-slot>
    <!-- END GLOBAL MANDATORY STYLES -->
    
    <!-- BREADCRUMB -->

    <!-- /BREADCRUMB -->
    
    <div class="row layout-top-spacing">

    </div>
    
    <div class="row">
        @foreach ($ruangan as $item)
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card style-2 mb-md-0 mb-4">
                <img alt="avatar" class="img-thumbnail" width="400"
                src="{{ ($item->foto) ? asset('uploads/Assets/' . $item->foto) : asset('img/ruangan.jpg') }}">
                <p>
                    <div class="badge badge-light-success"style="text-align: center;">
                        Jenis Gedung : {{$item->jenis_gedung}}
                    </div>
                </p>
                <div class="card-body px-0 pb-0">
                    <h6 class="card-title mb-1">Ruangan: {{$item->nama_ruangan}}</h6>
                    <h6 class="card-title mb-3">Kode Ruangan: {{$item->kode_ruangan}}</h6>
                    <hr>
                    <div class="d-flex justify-content-center">
                        <a class="badge badge-light-info text-start me-2 action-edit" 
                        href="/tata-usaha/pengembalian-ruangan/{{$item->id}}">Detail</a>


                    </div>
                </div>
            </div>
        </div>
    @endforeach
    </div>
   
    <!--  BEGIN CUSTOM SCRIPTS FILE  -->
    <x-slot:footerFiles>

    </x-slot>
    <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>