<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Parameter
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <meta name="csrf-token" content="{{ csrf_token() }}" />
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
            <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
            <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
            @vite(['resources/assets/js/widgets/modules-widgets.js'])
            <script src="{{ asset('plugins/global/vendors.min.js') }}"></script>
            @vite(['resources/assets/js/custom.js'])
            @vite(['resources/scss/light/assets/components/list-group.scss'])
            @vite(['resources/scss/light/assets/widgets/modules-widgets.scss'])
            @vite(['resources/scss/dark/assets/components/list-group.scss'])
            @vite(['resources/scss/dark/assets/widgets/modules-widgets.scss'])
            @vite(['resources/scss/light/assets/elements/alert.scss'])
            @vite(['resources/scss/dark/assets/elements/alert.scss'])
            @vite([
            'resources/rtl/scss/light/assets/elements/custom-pagination.scss',
            'resources/rtl/scss/dark/assets/elements/custom-pagination.scss'
            ])
            <script src="{{ asset('plugins/table/datatable/datatables.js') }}"></script>
            <script src="{{ asset('plugins/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
            @vite(['resources/assets/js/apps/invoice-list.js'])
            <script type="module" src="{{asset('plugins/table/datatable/datatables.js')}}"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

            <style>
                .dataTables_processing {
                    background-color: transparent;
                    border-color: transparent;
                    box-shadow: none;
                }
            </style>
            </x-slot>
            <x-widgets.breadcumb :titles="$titles = ['Parameter Penelitian']" />
            <div class="row layout-top-spacing">

                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Seminar Proposal">
                        <x-slot:before>
                            <div class="float-end">
                                <a type="button" href="{{route('admin.create.parameter.sempro')}}" class="btn btn-success bg-gradient btn-xs">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <line x1="12" x2="12" y1="5" y2="19" />
                                        <line x1="5" x2="19" y1="12" y2="12" />
                                    </svg>
                                    Tambah Parameter</a>
                            </div>
                        </x-slot:before>

                        <div class="row" id="cancel-row">
                            <div class="mt-4">
                                @if (Session::has('status'))
                                <p class="alert alert-info">{{ Session::get('status') }}</p>
                                @endif
                                @if (Session::has('status-err'))
                                <p class="alert alert-danger">{{ Session::get('status-err') }}</p>
                                @endif
                            </div>

                            <div class="table-responsive">
                                <table class="table  table-hover  data-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="text-align:center;">No</th>
                                            <th style=" text-align:center;">Indikator Penilaian</th>
                                            <th style="text-align:center;">Bobot</th>
                                            <th style="text-align:center;">Aksi</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                    </x-widgets.card-primary>
                    <br>
                    <x-widgets.card-primary title="Standar Kelulusan">
                        <div>
                            <table class="table  table-hover">
                                <thead>
                                    <tr>
                                        <th style="text-align:center; width:50%">Nilai Minimal</th>
                                        <th style="text-align:center; width:50%">Aksi</th>
                                    </tr>
                                </thead>

                                @if ($grade === null )
                                <form action="{{route('admin.store.nilai.parameter.sempro')}}" method="POST">
                                    @csrf
                                    <tbody>
                                        <tr>
                                            <th>
                                                <div class="mx-auto" style="width: 85px;">
                                                    <input class="form-control" name="nilai" id="nilai" type="number" min="0" max="100" required>
                                                </div>
                                            </th>
                                            <th style="text-align:center;">
                                                <button type="submit" class="btn btn-success">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                                        <polyline points="17 21 17 13 7 13 7 21" />
                                                        <polyline points="7 3 7 8 15 8" />
                                                    </svg>
                                                    Tambah</button>
                                            </th>

                                        </tr>
                                    </tbody>
                                </form>
                                @else
                                @foreach($pass as $pass)
                                <form action="{{route('admin.update.nilai.parameter.sempro',$pass->id)}}" method="POST">
                                    @csrf
                                    <tbody>
                                        <tr>
                                            <th>
                                                <div class="mx-auto" style="width: 85px;">
                                                    <input class="form-control" name="nilai_edit" id="nilai_edit" type="number" min="0" max="100" value="{{$pass->nilai}}" required>
                                                </div>
                                            </th>
                                            <th style="text-align:center;">
                                                <button type="submit" class="btn btn-info">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                                        <polyline points="17 21 17 13 7 13 7 21" />
                                                        <polyline points="7 3 7 8 15 8" />
                                                    </svg>Atur</button>
                                            </th>
                                        </tr>
                                    </tbody>
                                </form>
                                @endforeach
                                @endif

                            </table>
                        </div>
                    </x-widgets.card-primary>
                </div>
            </div>
            <!--  BEGIN CUSTOM SCRIPTS FILE  -->
            <x-slot:footerFiles>


                <script type="text/javascript">
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $(function() {
                        var table = $('.data-table').DataTable({
                            processing: true,
                            serverSide: true,
                            searching: false,
                            info: false,
                            lengthChange: false,
                            paginate: false,
                            ajax: "{{ route('admin.index.parameter.sempro') }}",
                            order: false,
                            language: {
                                "zeroRecords": "Belum terdapat parameter penilaian",
                                "processing": '<div class="spinner-border text-dark" role="status"><span class="visually-hidden">Loading...</span></div>'
                            },
                            columns: [{
                                    data: 'DT_RowIndex',
                                    name: 'DT_RowIndex',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-body-center',
                                },
                                {
                                    data: 'indikator',
                                    name: 'indikator',
                                    orderable: false,
                                    searchable: false,
                                    "width": "60%",
                                    render: function(data) {
                                        return '<div style="white-space:normal; width:100%">' + data + "</div>";
                                    }
                                },
                                {
                                    data: 'persentase',
                                    name: 'persentase',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-body-center',
                                    "width": "10%",
                                },
                                {
                                    data: 'action',
                                    name: 'action',
                                    orderable: false,
                                    searchable: false,
                                    className: 'dt-body-justify',
                                    "width": "25%",
                                },

                            ]
                        });
                    })

                    $(document).on('click', '.delete', function() {
                        var id = $(this).attr('id');
                        swal({
                            title: 'Apakah anda yakin untuk menghapus data?',
                            text: "Jika data sudah terhapus, tidak bisa dikembalikan.",
                            icon: "warning",
                            buttons: true,
                            dangerMode: true
                        }).then((hapus) => {
                            if (hapus) {
                                $.ajax({
                                    url: "{{route('admin.destroy.parameter.sempro')}}",
                                    method: "get",
                                    data: {
                                        id: id
                                    },
                                    success: function(res) {
                                        swal({
                                            title: 'Berhasil',
                                            text: "Data berhasil dihapus",
                                            icon: "success",
                                            buttons: false,
                                        })
                                        $('.data-table').DataTable().ajax.reload();
                                    },
                                    error: function(err) {
                                        swal({
                                            title: 'Peringatan',
                                            text: "Terjadi kesalahan, silahkan coba lagi.",
                                            icon: "warning",
                                            buttons: false,
                                        })
                                    }
                                })
                            }
                        });
                    });
                </script>

                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>