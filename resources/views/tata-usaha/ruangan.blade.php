<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{$title}} 
    </x-slot>

    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @vite(['resources/scss/light/assets/components/modal.scss'])
    @vite(['resources/scss/light/assets/components/tabs.scss'])
    @vite(['resources/scss/dark/assets/components/carousel.scss'])
    @vite(['resources/scss/dark/assets/components/modal.scss'])
    @vite(['resources/scss/dark/assets/components/tabs.scss'])
    <x-slot:headerFiles>
        <!--  BEGIN CUSTOM STYLE FILE  -->
        <!--  END CUSTOM STYLE FILE  -->
    </x-slot>
    <!-- END GLOBAL MANDATORY STYLES -->
    
    <!-- BREADCRUMB -->

    <!-- /BREADCRUMB -->
    <div class="row layout-top-spacing">

    </div>
    {{-- <div class="row layout-top-spacing">
        <div class="col-lg-3 col-md-3 col-sm-3 mb-4">
            <input id="t-text" type="text" name="txt" placeholder="Search" class="form-control" required="">
        </div>
    </div> --}}
    @include('tata-usaha.modal.tambah_ruangan')

    <div class="col-lg-3 col-md-3 col-sm-3 mb-4 float-right">
        <button type="button"
            class="btn border-none bg-success rounded outline-none shadow-none m-2 text-white float-right"
            data-bs-toggle="modal" data-bs-target="#tambah_ruangan">Tambah Ruangan</button>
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
                    <h6 class="card-title mb-3">Kapasitas: {{$item->kapasitas}}</h6>
                    @include('tata-usaha.modal.edit_ruangan')
                    <hr>
                    <div class="d-flex justify-content-center">
                        <a class="badge badge-light-primary text-start me-2 action-edit" href="javascript:void(0);"
                        data-bs-toggle="modal" data-bs-target="#edit_ruangan{{ $item->id }}"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="feather feather-edit-3">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z">
                            </path>
                        </svg></a>

                    <form class="badge badge-light-danger text-start" id="form-delete"
                        method="POST"action="javascript:void(0)">
                        @csrf
                        <a class="badge-light-danger" href="javascript:void(0);"
                            onclick="deleteruangan({{ $item->id }})"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="feather feather-trash">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path
                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                </path>
                            </svg></a>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script>
function refresh() {    
    setTimeout(function () {
        location.reload()
    }, 1900);
}
    </script>
    <script>
        function deleteruangan(id) {
                            const url = "/tata-usaha/ruangan/hapus/" + id;
                            swal({
                                title: `Apakah yakin untuk menghapus?`,
                                text: "Jika data sudah terhapus, tidak bisa dikembalikan.",
                                icon: "warning",
                                buttons: true,
                                dangerMode: true
                            }).then((willDelete) => {

                                if (willDelete) {
                                    $.ajax({
                                        type: "POST",
                                        beforeSend: function(xhr) {
                                            xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr(
                                                'content'))
                                        },
                                        url: url,
                                        data: $('#form-delete').serialize(),
                                        success: function(res) {
                                            swal({
                                                title: `Berhasil`,
                                                text: "Jadwal berhasil dihapus.",
                                                icon: "success",
                                                buttons: false,
                                            })
                                            refresh()
                                        },error: function(err) {
                                            swal({
                                                title: `Peringatan`,
                                                text: "Terjadi kesalahan, silahkan coba lagi. (Kemungkinan ruaangan masih digunakan/dipinjam)))",
                                                icon: "warning",
                                                buttons: false,
                                            })
                                        }
                                    });

                                }

                            });
                        }
    </script>
    <!--  BEGIN CUSTOM SCRIPTS FILE  -->
    <x-slot:footerFiles>

    </x-slot>
    <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>