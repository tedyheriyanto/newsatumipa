<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{$title}}
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            <link type="text/css" rel="stylesheet" href="{{ asset('fontawesome-free-6.4.2-web/css/all.min.css') }}">
            <meta name="csrf-token" content="{{ csrf_token() }}">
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

            @vite(['resources/scss/dark/assets/components/modal.scss'])
            @vite(['resources/scss/dark/assets/apps/contacts.scss'])
            @vite(['resources/rtl/scss/light/assets/elements/custom-pagination.scss', 'resources/rtl/scss/dark/assets/elements/custom-pagination.scss'])

            <!--  END CUSTOM STYLE FILE  -->
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->
            <x-widgets.breadcumb :titles="$titles = [ route('data_pengguna.view') =>'Dashboard', route('jurusan.index') =>'Data Pengguna']" />

            <x-widgets.card-primary title="Data Pengguna">
                <x-slot:before>
                    <div class="float-end">
                        <a class="btn btn-success" href="javascript:void(0)" id="createNewProduct"> Tambahkan Akun</a>
                    </div>
                </x-slot:before>

                <div class="col-xl-6 col-lg-5 col-md-8 col-sm-7 filtered-list-search layout-spacing align-self-center">
                    <form class="form-inline my-2 my-lg-0" action="{{ url()->current() }}" method="GET">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="search" class="form-control product-search" id="input-search" placeholder="Nama atau NIM" name="keyword" value="{{ request()->input('keyword') }}">

                        </div>
                    </form>
                </div>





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
                        <table class="table table-hover" style="white-space: nowrap; overflow-x: hidden">
                            <thead style=" text-align: center;">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Prodi</th>
                                    <th>NIM/NIP</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody style=" text-align: center;">
                                @foreach ($user as $y)
                                <tr>
                                    <td class="py-1" style=" text-align: center;">{{ $loop->iteration }}</td>
                                    <td> {{$y->name}}</td>
                                    <td> {{$y->prodi->nama_prodi ?? ""}}</td>
                                    <td> {{$y->nim_nip}} </td>
                                    <td>{{$y->status}}</td>
                                    <td>
                                        <form method="POST" action="{{ route('delete.admin-user', $y->id) }}">

                                            @method('delete')
                                            @csrf
                                            <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                                                <!-- penambahan -->
                                                <a href="/administrator/data_pengguna/{{$y->id}}" class="btn btn-sm btn-outline-info btn-fw" title='Detail'><i class="fa fa-circle-info fa-lg"></i></a>
                                                <input name="_method" type="hidden" value="DELETE">

                                                <button type="submit" class="btn btn-sm btn-outline-info btn-fw show_confirm" data-toggle="tooltip" title='Delete'>
                                                    <i class="fa-solid fa-trash fa-lg" style="color: #ff0000;"></i>
                                                </button>
                                                
                                                <!-- end penambahan -->

                                                <div class="btn-group" role="group">
                                                    <button id="btnGroupDrop1" type="button" class="btn btn-sm btn-outline-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa-solid fa fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                                        <li><a class="dropdown-item" href="#exampleModal{{$y->id}}" data-toggle="modal" data-target="#exampleModal{{$y->id}}" title='Edit'>Ubah Data</a></li>
                                                        <li><a class="dropdown-item" href="{{url('/administrator/data_pengguna/ubahpass/')}}/{{$y->id}}">Ubah Password</a></li>
                                                        <li><a class="dropdown-item" href="{{url('/ngatur/roles-assignment/')}}/{{$y->id}}/edit?model=users">Ganti Role</a></li>
                                                    </ul>
                                                </div>
                                            </div>

                                        </form>
                                    </td>
                                </tr>
                                {{-- modal edit --}}
                                <div class="modal fade bd-example-modal-lg" id="exampleModal{{$y->id}}" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <form action="{{ url('/administrator/data_pengguna/edit/'.$y->id) }}" method="post">
                                        {{csrf_field()}}
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModal">Edit</h5>
                                                </div>
                                                <div class="modal-body">

                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Name</label>
                                                        <input type="text" class="form-control" id="name" autoincrement="false" name="name" value="{{ $y->name }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Email</label>
                                                        <input type="text" class="form-control" id="email" name="email" value="{{ $y->email }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Nim/Nip</label>
                                                        <input type="text" class="form-control" id="nim_nip" name="nim_nip" value="{{ $y->nim_nip }}">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Prodi</label>
                                                        <select class="form-select-lg form-select" name="prodi" id="prodi">

                                                            <option value="1" {{ $y->prodi_id == '1' ? 'selected' : '' }}>Sistem Informasi</option>
                                                            <option value="2" {{ $y->prodi_id == '2' ? 'selected' : '' }}>Rekayasa Sistem Komputer</option>
                                                            <option value="3" {{ $y->prodi_id == '3' ? 'selected' : '' }}>S1 Kimia</option>
                                                            <option value="4" {{ $y->prodi_id == '4' ? 'selected' : '' }}>S2 Kimia</option>
                                                            <option value="5" {{ $y->prodi_id == '5' ? 'selected' : '' }}>Biologi</option>
                                                            <option value="6" {{ $y->prodi_id == '6' ? 'selected' : '' }}>Fisika</option>
                                                            <option value="7" {{ $y->prodi_id == '7' ? 'selected' : '' }}>Geofisika</option>
                                                            <option value="8" {{ $y->prodi_id == '8' ? 'selected' : '' }}>Matematika</option>
                                                            <option value="9" {{ $y->prodi_id == '9' ? 'selected' : '' }}>Statistika</option>
                                                            <option value="10" {{ $y->prodi_id == '10' ? 'selected' : '' }}>Ilmu Kelautan</option>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Status</label>
                                                        <select class="form-select-lg form-select" name="status" id="status">

                                                            <option value="Aktif" {{ $y->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                            <option value="Tidak Aktif" {{ $y->status == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                                        </select>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>




                                {{--modal tambah--}}
                                <div class="modal fade" id="ajaxModel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title" id="modelHeading"></h4>
                                            </div>
                                            <div class="modal-body">
                                                <form id="productForm" name="productForm" class="form-horizontal">
                                                    <input type="hidden" name="product_id" id="product_id">

                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Name</label>
                                                        <input type="text" class="form-control" id="name" autoincrement="false" name="name">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Email</label>
                                                        <input type="text" class="form-control" id="email" name="email">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Nim/Nip</label>
                                                        <input type="text" class="form-control" id="nim_nip" name="nim_nip">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Password</label>
                                                        <input type="text" class="form-control" id="password" name="password">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Prodi</label>
                                                        <select class="form-select-lg form-select" name="prodi" id="prodi">
                                                            <option value="">-- Pilih --</option>
                                                            <option value="1">Sistem Informasi</option>
                                                            <option value="2">Rekayasa Sistem Komputer</option>
                                                            <option value="3">S1 Kimia</option>
                                                            <option value="4">S2 Kimia</option>
                                                            <option value="5">Biologi</option>
                                                            <option value="6">Fisika</option>
                                                            <option value="7">Geofisika</option>
                                                            <option value="8">Matematika</option>
                                                            <option value="9">Statistika</option>
                                                            <option value="10">Ilmu Kelautan</option>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Status</label>
                                                        <select class="form-select-lg form-select" name="status" id="status">
                                                            <option value="">-- Pilih --</option>
                                                            <option value="Aktif">Aktif</option>
                                                            <option value="Tidak Aktif">Tidak Aktif</option>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="recipient-name" class="col-form-label">Login Sebagai</label>
                                                        <select class="form-select-lg form-select" name="role" id="role">
                                                            <option value="">-- Pilih --</option>
                                                            <option value="administrator">Administrator</option>
                                                            <option value="dekan">Dekan</option>
                                                            <option value="wadek-satu">Wakil Dekan 1</option>
                                                            <option value="wadek-dua">Wakil Dekan 2</option>
                                                            <option value="wadek-tiga">Wakil Dekan 3</option>
                                                            <option value="kajur">Ketua Jurusan</option>
                                                            <option value="sekjur">Sekretaris Jurusan</option>
                                                            <option value="kaprodi">Ketua Program Studi</option>
                                                            <option value="sekprodi">Sekretaris Program Studi</option>
                                                            <option value="kalab">Kepala Laboratorium</option>
                                                            <option value="dosen">Dosen</option>
                                                            <option value="tendik">Tenaga Kependidikan</option>
                                                            <option value="kabag">Kepala Bagian</option>
                                                            <option value="kasubbag">Kepala Sub Bagian</option>
                                                            <option value="operator-akademik">Operator Akademik</option>
                                                            <option value="tata-usaha">Staff Tata Usaha</option>
                                                            <option value="mahasiswa">Mahasiswa</option>
                                                        </select>
                                                    </div>


                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                        <button type=" submit" class="btn btn-primary" id="saveBtn" value="create">Tambahkan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @endforeach


                            </tbody>
                        </table>
                    </div>
                </div>
                {{ $user->links('pages-rtl.element.pagination') }}
            </x-widgets.card-primary>

            <!--  BEGIN CUSTOM SCRIPTS FILE  -->
            <x-slot:footerFiles>

                <script src="{{asset('plugins/apex/apexcharts.min.js')}}"></script>
                {{-- <script src="{{asset('plugins/apex/custom-apexcharts.js')}}"></script> --}}
                @vite(['resources/assets/js/widgets/modules-widgets.js'])
                <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>

                <script type="text/javascript">
                    $(function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });
                        /*------------------------------------------
                        --------------------------------------------
                        Click to Button
                        --------------------------------------------
                        --------------------------------------------*/
                        $('#createNewProduct').click(function() {
                            $('#saveBtn').val("create-product");
                            $('#product_id').val('');
                            $('#productForm').trigger("reset");
                            $('#modelHeading').html("Tambahkan Akun");
                            $('#ajaxModel').modal('show');
                        });

                        /*------------------------------------------
                        --------------------------------------------
                        Click to Edit Button
                        --------------------------------------------
                        --------------------------------------------*/

                        /*------------------------------------------
                        --------------------------------------------
                        Create Product Code
                        --------------------------------------------
                        --------------------------------------------*/
                        $('#saveBtn').click(function(e) {
                            e.preventDefault();
                            $(this).html('Sending..');

                            $.ajax({
                                data: $('#productForm').serialize(),
                                url: "{{ route('tambah.admin-user') }}",
                                type: "POST",
                                dataType: 'json',
                                success: function(data) {

                                    $('#productForm').trigger("reset");
                                    $('#ajaxModel').modal('hide');
                                    table.draw();

                                },
                                error: function(data) {
                                    console.log('Error:', data);
                                    $('#saveBtn').html('Save Changes');

                                }
                            });
                        });

                        /*------------------------------------------
                        --------------------------------------------
                        Delete Product Code
                        --------------------------------------------
                        --------------------------------------------*/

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
                </script>
                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>