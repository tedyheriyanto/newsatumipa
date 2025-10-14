<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        {{$title}}
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            @vite(['resources/scss/light/assets/components/modal.scss'])

            @vite(['resources/scss/dark/assets/components/modal.scss'])

            <!--  END CUSTOM STYLE FILE  -->
            </x-slot>
            <!-- END GLOBAL MANDATORY STYLES -->

            <x-slot:scrollspyConfig>
                data-bs-spy="scroll" data-bs-target="#navSection" data-bs-offset="100"
                </x-slot>

                <div class="row app-notes layout-top-spacing" id="cancel-row">
                    <div class="col-lg-12">

                        <h5>Detail Aset</h5>
                        @foreach ($_aset as $item)
                        <div id="ct" class="note-container note-grid">

                            <div class="note-item all-notes note-social">
                                <div class="note-inner-content">
                                    <div class="note-content">
                                        <p class="note-title">
                                            <img 
                                            alt="avatar" 
                                            class="img-thumbnail" 
                                            width="400" 
                                            src="{{ asset('uploads/Assets/' . $item->foto) }}">
                                        </p>
                                        <div class="note-description-content">
                                            <p class="note-description"> {{ $item->nama_aset }}</p>
                                            <p class="meta-time"> {{ $item->jumlah_aset }}</p>
                                            <p class="note-title">
                                                {{ $item->deskripsi }}
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>



                        </div>



                    </div>
                </div>
                @endforeach
                <!--  BEGIN CUSTOM SCRIPTS FILE  -->
                <x-slot:footerFiles>
                    <script src="{{asset('plugins/global/vendors.min.js')}}"></script>
                    @vite(['resources/assets/js/apps/notes.js'])
                    </x-slot>
                    <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>