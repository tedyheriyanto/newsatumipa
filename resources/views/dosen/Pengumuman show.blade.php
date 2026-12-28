<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Pengumuman
        </x-slot>
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}" />

            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
            <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
            <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="{{ asset('plugins/global/vendors.min.js') }}"></script>
            <script src="{{ asset('plugins/table/datatable/datatables.js') }}"></script>
            <script src="{{ asset('plugins/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
            @vite(['resources/assets/js/custom.js'])
            @vite(['resources/assets/js/apps/invoice-list.js'])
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
                    height: 27px;
                    margin-top: -22px;
                }


                .content_area {
                    max-height: 50px;
                    overflow: hidden;
                    font-size: 16px;
                    transition: max-height 0.5s ease;
                }

                .show-content {
                    max-height: none;
                }

                .read-more {
                    display: none;
                }

                .student_checkbox:checked {
                    background-color: #ffc107;
                    border-color: #ffc107;
                }
            </style>
            <x-widgets.breadcumb :titles="$titles = [ route('admin.pengumuman') =>'Pengumuman']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Index Pengumuman">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-info" href="{{ route('admin.pengumuman') }}">
                                    << Kembali</a>
                            </div>
                        </x-slot:before>


                        <div class="row">
                            @foreach ($pengumuman as $pgm)
                            <div class="row-sm-4">
                                <div class="card">

                                    <div class="card-header p-3 mb-2 bg-dark text-white" id="headingTwo">

                                        <div class="float-end">
                                            <form method="POST" action="{{ route('admin.pengumuman.delete', $pgm->id) }}">
                                                @method('delete')
                                                @csrf
                                                <a type="button" href="{{route('admin.pengumuman.edit',$pgm->id)}}" class="btn btn-info btn-xs">
                                                    <!-- https://feathericons.dev/?search=edit3&iconset=feather -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                        <path d="M12 20h9" />
                                                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                                    </svg>
                                                    Edit</a>

                                                <button type="submit" id="delete" name="delete" class="btn btn-danger btn-xs show_confirm"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                        <polyline points="3 6 5 6 21 6" />
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                        <line x1="10" x2="10" y1="11" y2="17" />
                                                        <line x1="14" x2="14" y1="11" y2="17" />
                                                    </svg>Hapus</button>
                                            </form>

                                        </div>

                                        <h4 class="text-white">
                                            {{$pgm->judul_pengumuman}}
                                        </h4>



                                    </div>

                                    <div class="card-body">
                                        <div class="content_area">
                                            <p>{!!$pgm->isi_pengumuman!!}
                                            </p>
                                            @if ($pgm->lampiran!= null)
                                            @foreach (json_decode($pgm->lampiran) as $picture)
                                            <p>{{$picture}}</p>
                                            <object data="{{ asset('uploads/Assets/'.$picture) }}" width="600" height="400"></object>
                                            @endforeach
                                            @endif
                                        </div>

                                        <div id="gradient" class="show-minimize-gradient minimize-overview-gradient "></div>
                                        <a role="button" class="read-more text-primary" style=" font-size:medium">Lihat selengkapnya</a>
                                    </div>
                                </div>
                                <br>
                            </div>
                            @endforeach
                        </div>





                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                <script>
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });



                    $('.show_confirm').click(function(event) {

                        var form = $(this).closest("form");

                        var name = $(this).data("name");

                        event.preventDefault();

                        swal({
                            title: `Apakah yakin untuk hapus data ini?`,
                            text: "Jika data sudah terhapus, tidak bisa dikembalikan.",
                            icon: "warning",
                            buttons: true,
                            dangerMode: true
                        }).then((willDelete) => {

                            if (willDelete) {

                                form.submit();

                            }

                        });

                    });

                    $(document).ready(function() {
                        var content = $('.content_area');
                        var button = $('.read-more');

                        // Check if content exceeds max height for each pair
                        for (var i = 0; i < content.length; i++) {
                            if (content[i].scrollHeight > content[i].offsetHeight) {
                                button.eq(i).show();
                            }
                        }

                        // Read More button click event for each button
                        button.on('click', function() {
                            var currentIndex = button.index($(this));
                            var currentContent = content.eq(currentIndex);

                            currentContent.toggleClass('show-content');
                            if (currentContent.hasClass('show-content')) {
                                $(this).text('Kembalikan');
                                $(this).closest("#gradient").remove();
                            } else {
                                $(this).text('Lihat selengkapnya');
                                $(this).closest("#gradient").remove();
                            }
                        });


                    });
                </script>

                </x-slot>
</x-base-layout>