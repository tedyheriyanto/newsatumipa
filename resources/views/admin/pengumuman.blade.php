<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{ $title }}
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            <meta name="csrf-token" content="{{ csrf_token() }}" />


            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
            <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>

            </x-slot>
            <style>
                .minimize-overview-gradient {
                    position: relative;
                    background: -moz-linear-gradient(top, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 1) 100%);
                    /* FF3.6-15 */
                    background: -webkit-linear-gradient(top, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 1) 100%);
                    /* Chrome10-25,Safari5.1-6 */
                    background: linear-gradient(to bottom, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 1) 100%);
                    /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
                    filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#00ffffff', endColorstr='#ffffff', GradientType=0);
                    /* IE6-9 */
                }

                .show-minimize-gradient {
                    height: 25px;
                    margin-top: -17px;
                }

                #module {

                    font-size: 1rem;
                    line-height: 1.3;
                }

                #module #collapseExample.collapse:not(.show) {
                    display: block;
                    height: 4rem;
                    overflow: hidden;
                }

                #module #collapseExample.collapsing {
                    height: 3rem;
                }

                #module a.collapsed:after {
                    content: '+ Baca Selengkapnya';
                    font-size: 1rem;
                    color: #008BAA;
                }

                #module a:not(.collapsed):after {
                    content: '- Baca Selengkapnya';
                    font-size: 1rem;
                    color: #008BAA;
                }
            </style>
            <!-- END GLOBAL MANDATORY STYLES -->
            <x-widgets.card-primary title="Pengumuman">
                <x-slot:before>
                    <div class="float-end">
                        <button type="button" name="add" id="add_data" class="btn btn-success btn-xs">Tambahkan</button>
                        <button type="button" id="bulk_delete" name="bulk_delete" class="btn btn-danger btn-xs">Delete All Selected</button>
                    </div>

                </x-slot:before>
                <x-slot:scrollspyConfig>

                    </x-slot>
                    <div class="row" id="cancel-row">
                        <div class="mt-4">
                            @if (Session::has('status'))
                            <p class="alert alert-info">{{ Session::get('status') }}</p>
                            @endif
                            @if (Session::has('status-err'))
                            <p class="alert alert-danger">{{ Session::get('status-err') }}</p>
                            @endif
                        </div>



                        <div class="card" id="module">
                            <div class="card-header" id="headingTwo" style="background-color: black;">
                                <h5 class="card-title">
                                    Halo
                                </h5>
                            </div>
                            <div class="collapse" id="collapseExample" aria-expanded="false" style="background-color: yellow;">
                                <div class="card-body ">

                                    <p class="card-text" style="color: black;"> Bacon ipsum dolor amet doner picanha tri-tip biltong leberkas salami meatball tongue filet mignon landjaeger tail. Kielbasa salami tenderloin picanha spare ribs, beef ribs strip steak jerky cow. Pork chop chicken ham hock beef ribs turkey jerky. Shoulder
                                        beef capicola doner, tongue tail sausage short ribs andouille. Rump frankfurter landjaeger t-bone, kielbasa doner ham hock shankle venison. Cupim capicola kielbasa t-bone, ball tip chicken andouille venison pork chop doner bacon beef ribs kevin shankle.
                                        Short loin leberkas tenderloin ground round shank, brisket strip steak ham hock ham.</p>

                                </div>
                            </div>
                            <div class="minimize-overview-gradient show-minimize-gradient"></div>
                            <a role="button" class="collapsed" data-toggle="collapse" href="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
                            </a>
                        </div>
                    </div>
            </x-widgets.card-primary>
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
                    $('.collapse').collapse()
                    $(function() {
                        var table = $('.data-table').DataTable({
                            processing: true,
                            serverSide: true,
                            ajax: "{{ route('admin.pengumuman') }}",
                            order: [
                                [2, 'asc']
                            ],
                            columns: [{
                                    data: 'checkbox',
                                    name: 'checkbox',
                                    orderable: false,
                                    searchable: false,
                                },
                                {
                                    data: 'DT_RowIndex',
                                    name: 'DT_RowIndex',
                                    orderable: false,
                                    searchable: false
                                },
                                {
                                    data: 'nama',
                                    name: 'nama'
                                },
                                {
                                    data: 'nim',
                                    name: 'nim'
                                },
                                {
                                    data: 'judul',
                                    name: 'judul'
                                },
                                {
                                    data: 'status',
                                    name: 'status'
                                },

                                {
                                    data: 'action',
                                    name: 'action',
                                    orderable: false,
                                    searchable: false
                                },

                            ]
                        });
                    })

                    $(document).ready(function() {
                        $('#master').on('click', function(e) {
                            if ($(this).is(':checked', true)) {
                                $(".student_checkbox").prop('checked', true);
                            } else {
                                $(".student_checkbox").prop('checked', false);
                            }
                        });

                        $('#add_data').click(function() {
                            $('#studentModal').modal('show');
                            $('#student_form')[0].reset();
                            $('#form_output').html('');
                            $('#button_action').val('insert');
                            $('#action').val('Add');
                            $('.modal-title').text('Add Data');
                        });


                        $('#student_form').on('submit', function(event) {
                            event.preventDefault();
                            var form_data = $(this).serialize();
                            $.ajax({
                                url: "{{ route('ajaxdata.postdata') }}",
                                method: "POST",
                                data: form_data,
                                dataType: "json",
                                success: function(data) {
                                    if (data.error.length > 0) {
                                        var error_html = '';
                                        for (var count = 0; count < data.error.length; count++) {
                                            error_html += '<div class="alert alert-danger">' + data.error[count] + '</div>';
                                        }
                                        $('#form_output').html(error_html);
                                    } else {
                                        $('#form_output').html(data.success);
                                        $('#student_form')[0].reset();
                                        $('#action').val('Add');
                                        $('.modal-title').text('Add Data');
                                        $('#button_action').val('insert');
                                        $('.data-table').DataTable().ajax.reload();
                                    }
                                }
                            })
                        });

                        $(document).on('click', '.edit', function() {
                            var id = $(this).attr("id");
                            $('#form_output').html('');
                            $.ajax({
                                url: "{{route('ajaxdata.fetchdata')}}",
                                method: 'get',
                                data: {
                                    id: id
                                },
                                dataType: 'json',
                                success: function(data) {
                                    $('#nama').val(data.nama);
                                    $('#nim').val(data.nim);
                                    $('#judul').val(data.judul);
                                    $('#tempat').val(data.tempat);
                                    $('#tanggal').val(data.tanggal);
                                    $('#jam').val(data.jam);
                                    $('#student_id').val(id);
                                    $('#studentModal').modal('show');
                                    $('#action').val('Edit');
                                    $('.modal-title').text('Edit Data');
                                    $('#button_action').val('update');
                                }
                            })
                        });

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
                                        url: "{{route('ajaxdata.removedata')}}",
                                        mehtod: "get",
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

                        $('#bulk_delete').on('click', function() {
                            var id = [];
                            $('.student_checkbox:checked').each(function() {
                                id.push($(this).val());
                            });
                            if (id.length > 0) {
                                swal({
                                    title: 'Apakah anda yakin untuk menghapus data?',
                                    text: "Jika data sudah terhapus, tidak bisa dikembalikan.",
                                    icon: "warning",
                                    buttons: true,
                                    dangerMode: true
                                }).then((hapus) => {
                                    if (hapus) {
                                        $.ajax({
                                            url: "{{ route('ajaxdata.massremove')}}",
                                            method: "get",
                                            data: {
                                                id: id
                                            },
                                            success: function(data) {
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
                                        });

                                    }
                                });
                            } else {
                                swal({
                                    title: 'Tidak ada data terpilih',
                                    text: "Pilihlah paling sedikit satu data untuk dihapus",
                                    icon: "warning",
                                    buttons: false,
                                })
                            }

                        });

                        $('#judul').on('change', function() {
                            var nim = $(this).val();
                            $.ajax({
                                url: "/administrator/nim/get-data",
                                type: "POST",
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    nim: nim
                                },
                                success: function(data) {
                                    $("#nama").val(data.nama);
                                    $("#nim").val(data.nim);
                                },
                                error: function() {
                                    alert('Failed to get data');
                                }
                            });

                        });

                        //Ubah status

                        $(document).on('click', '.tolak', function() {
                            var id = $(this).attr("id");
                            $('#form_out').html('');
                            $.ajax({
                                url: "{{route('ajaxdata.fetchalasan')}}",
                                method: 'get',
                                data: {
                                    id: id
                                },
                                dataType: 'json',
                                success: function(data) {

                                    $('#alasan').val(data.alasan);
                                    $('#alasan_id').val(id);
                                    $('#alasan').modal('show');
                                    $('#action').val('Kirim');
                                    $('.modal-title').text('Masukkan Alasan');
                                    $('#button_action').val('update');
                                }
                            })
                        });


                        $('#form_alasan').on('submit', function(event) {
                            event.preventDefault();
                            var form_data = $(this).serialize();
                            $.ajax({
                                url: "{{ route('ajaxdata.postalasan') }}",
                                method: "POST",
                                data: form_data,
                                dataType: "json",
                                success: function(data) {
                                    if (data.error.length > 0) {
                                        var error_html = '';
                                        for (var count = 0; count < data.error.length; count++) {
                                            error_html += '<div class="alert alert-danger">' + data.error[count] + '</div>';
                                        }
                                        $('#form_out').html(error_html);
                                    } else {
                                        $('#form_out').html(data.success);
                                        $('#form_alasan')[0].reset();
                                        $('.data-table').DataTable().ajax.reload();
                                    }
                                }
                            })
                        });

                        $(document).on('click', '.terima', function() {
                            var id = $(this).attr("id");
                            $('#form_out').html('');
                            event.preventDefault();
                            var form_data = $(this).serialize();
                            swal({
                                title: `Apakah anda yakin untuk ubah status penerimaan proposal?`,
                                icon: "warning",
                                buttons: true,
                                dangerMode: true
                            }).then((tambah) => {
                                if (tambah) {
                                    $.ajax({
                                        url: "{{route('ajaxdata.terimastatus')}}",
                                        method: 'POST',
                                        data: {
                                            id: id,
                                            form_data,
                                        },
                                        dataType: 'json',
                                        success: function(res) {
                                            swal({
                                                title: `Berhasil`,
                                                text: "Status berhasil di ubah",
                                                icon: "success",
                                                buttons: false,
                                            })
                                            $('.data-table').DataTable().ajax.reload();
                                        },
                                        error: function(err) {
                                            swal({
                                                title: `Peringatan`,
                                                text: "Terjadi kesalahan, silahkan coba lagi.",
                                                icon: "warning",
                                                buttons: false,
                                            })
                                        }


                                    })


                                }

                            });

                        });


                        /* 
                         $('#judul').on('change', function() {
                             var id = $(this).val();
                             $.ajax({
                                 url: '/administrator/pengumuman/' + encodeURI(id),
                                 method: 'GET',
                                 success: function(response) {
                                     $('#nama').val(response.nama);
                                     $('#nim').val(response.nim);
                                 },
                                 error: function(error) {
                                     console.log(error);
                                 }
                             });
                         });
                         */
                    });
                </script>

                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>