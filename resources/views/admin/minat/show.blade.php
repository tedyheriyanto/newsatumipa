<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Bidang Minat
        </x-slot>
        <x-slot:headerFiles>

            @vite(['resources/scss/light/assets/elements/alert.scss'])
            @vite(['resources/scss/dark/assets/elements/alert.scss'])




            @vite(['resources/rtl/scss/light/assets/elements/custom-pagination.scss', 'resources/rtl/scss/dark/assets/elements/custom-pagination.scss'])
            </x-slot>

            <x-widgets.breadcumb :titles="$titles = [ route('minat.index') =>'Bidang Minat']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Detail Bidang Minat">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-info" href="{{ route('minat.index') }}">
                                    << Kembali</a>
                            </div>
                        </x-slot:before>
                        <ul>
                            <li>ID: {{$minat->id}}</li>
                            <li>Nama Jurusan: {{$minat->minat}}</li>
                        </ul>
                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                @vite(['resources/assets/js/widgets/modules-widgets.js'])
                <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
                </x-slot>
</x-base-layout>