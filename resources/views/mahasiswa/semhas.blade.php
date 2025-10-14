<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{ $title }}
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            <meta name="csrf-token" content="{{ csrf_token() }}" />

            <link rel="stylesheet" href="{{ asset('plugins/table/datatable/datatables.css') }}">
            @vite(['resources/scss/light/plugins/table/datatable/dt-global_style.scss'])
            @vite(['resources/scss/light/assets/apps/invoice-list.scss'])
            @vite(['resources/scss/light/assets/components/modal.scss'])

            @vite(['resources/scss/dark/assets/components/modal.scss'])
            @vite(['resources/scss/dark/plugins/table/datatable/dt-global_style.scss'])
            @vite(['resources/scss/dark/assets/apps/invoice-list.scss'])
            <!--  END CUSTOM STYLE FILE  -->
            {{-- modal --}}
            @vite(['resources/scss/light/assets/components/carousel.scss'])
            @vite(['resources/scss/light/assets/components/modal.scss'])
            @vite(['resources/scss/light/assets/components/tabs.scss'])
            @vite(['resources/scss/dark/assets/components/carousel.scss'])
            @vite(['resources/scss/dark/assets/components/modal.scss'])
            @vite(['resources/scss/dark/assets/components/tabs.scss'])
            <link rel="stylesheet" href="{{ asset('plugins/animate/animate.css') }}">
            <link rel="stylesheet" href="{{ asset('plugins/filepond/filepond.min.css') }}">
            <link rel="stylesheet" href="{{ asset('plugins/filepond/FilePondPluginImagePreview.min.css') }}">
            @vite(['resources/scss/light/plugins/filepond/custom-filepond.scss'])
            @vite(['resources/scss/dark/plugins/filepond/custom-filepond.scss'])
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->

            <x-slot:scrollspyConfig>
                data-bs-spy="scroll" data-bs-target="#navSection" data-bs-offset="100"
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

                    <div class="d-flex justify-content-between">
                        <div class="mt-4">
                            <a class="btn btn-success" href="javascript:void(0)" id="createNewProduct"> Daftar Seminar Hasil</a>
                        </div>
                    </div>

                    <div class="col-xl-12 col-lg-12 col-sm-12 layout-top-spacing layout-spacing">
                        <div class="widget-content widget-content-area br-8">


                            <!-- Modal -->

                            <table id="style-1" class="table style-1 dt-table-hover ">
                                <thead>
                                    <tr>
                                        <th class="checkbox-column"> Record no. </th>

                                        <th>Nama Ruangan</th>
                                        <th>Kode Ruangan</th>
                                        <th>Jenis Gedung</th>
                                        <th>Status</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Selesai Pinjam</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td class="checkbox-column"> </td>
                                        <td>
                                            <p class="align-self-center mb-0 user-name">

                                            </p>
                                        </td>
                                        <td>
                                            <p class="align-self-center mb-0 user-name">

                                            </p>
                                        </td>
                                        <td>
                                            <p class="align-self-center mb-0 user-name">

                                            </p>
                                        </td>


                                    </tr>


                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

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



                    </x-slot>
                    <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>