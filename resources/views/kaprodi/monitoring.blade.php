<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{ $title }}
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
            <script src="assets/plugins/global/plugins.bundle.js"></script>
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
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->

            <x-slot:scrollspyConfig>
                <div class="row layout-top-spacing">
                    <div class="col-md-12">
                        <x-widgets.card-primary title="Data Mahasiswa">

                            {{-- <x-slot:before>
                                <div class="float-end">
                                    <button type="button" name="add" id="add_data" class="btn btn-success btn-xs">Tambahkan</button>
                                    <button type="button" id="bulk_delete" name="bulk_delete" class="btn btn-danger btn-xs">Delete All Selected</button>
                                </div>
    
                            </x-slot:before> --}}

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
                                    <table class="table  table-hover  data-table" id="data-table">
                                        <thead class="table-light">
                                            <tr>

                                                <th width="1px">No</th>
                                                <th>Nama</th>
                                                <th>NIM</th>
                                                <th>Status</th>
                                                <th>Durasi Pengerjaan</th>
                                                <th>Aksi</th>

                                            </tr>
                                        </thead>
                                        <tbody class="table-group-divider">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </x-widgets.card-primary>
                    </div>
                </div>




                <!-- Modal -->



                <!--  BEGIN CUSTOM SCRIPTS FILE  -->
                <x-slot:footerFiles>
                    <script src="{{ asset('plugins/global/vendors.min.js') }}"></script>
                    @vite(['resources/assets/js/custom.js'])
                    <script src="{{ asset('plugins/table/datatable/datatables.js') }}"></script>
                    <script src="{{ asset('plugins/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
                    @vite(['resources/assets/js/apps/invoice-list.js'])
                    <script type="module" src="{{asset('plugins/table/datatable/datatables.js')}}"></script>
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
                    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                
                <script type="text/javascript">
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $(function() {
                            var table = $('#data-table').DataTable({
                                processing: true,
                                serverSide: true,
                                ajax: "{{ route('kaprodi.monitoring') }}",
                                order: 
                                    [2, 'asc']
                                ,
                                columns: [{
                                        data: 'DT_RowIndex',
                                        name: 'DT_RowIndex',
                                        orderable: false,
                                        searchable: false
                                    },
                                    {
                                        data: 'nama_mahasiswa',
                                        name: 'nama_mahasiswa',
                                    },
                                    {
                                        data: 'nim_mahasiswa',
                                        name: 'nim_mahasiswa',
                                    },
                                    {
                                        data: 'tahapan_ta',
                                        name: 'tahapan_ta',
                                    },
                                    {
                                        data: 'durasi_pengerjaan',
                                        name: 'durasi_pengerjaan'
                                    },
                                    {
                                        data: 'action',
                                        name: 'action',
                                        orderable: false,
                                        searchable: false
                                    }
                                ]
                            });
                        })
    
                        // $('#nim').on('change', function() {
                        //     var nim = $(this).val();
                        //     $.ajax({
                        //         url: "/dosen-kaprodi/nim/get-data",
                        //         type: "POST",
                        //         data: {
                        //             _token: "{{ csrf_token() }}",
                        //             nim: nim
                        //         },
                        //         success: function(data) {
                        //             $("#nama").val(data.nama_mahasiswa);
                        //         },
                        //         error: function() {
                        //             swal({
                        //                 title: "NIM Salah",
                        //                 text: "Periksa kembali NIM anda",
                        //                 icon: "error",
                        //                 buttons: false,
                        //             });
                        //             $("#nim").val('');
                        //         }
                        //     });
    
                        // });

                </script>

                    </x-slot>
                    <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>