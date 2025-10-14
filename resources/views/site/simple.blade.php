<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Simple Page
        </x-slot>

        <!-- BEGIN GLOBAL MANDATORY STYLES -->
        <x-slot:headerFiles>
            <!--  BEGIN CUSTOM STYLE FILE  -->
            <link rel="stylesheet" href="{{asset('plugins/apex/apexcharts.css')}}">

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

            <!-- BREADCRUMB -->
            <x-widgets.breadcumb :titles="$titles = [ route('sales') =>'Sites','#' =>'Simple']" />

            <div class="row layout-top-spacing">
                <x-widgets.alert />
                <div class="col-md-12">
                    <x-widgets.card-primary title="Judul">
                        <p class="mb-0">Ini adalah isi.</p>
                    </x-widgets.card-primary>
                </div>
            </div>
            <!--  BEGIN CUSTOM SCRIPTS FILE  -->
            <x-slot:footerFiles>
                </x-slot>
                <!--  END CUSTOM SCRIPTS FILE  -->
</x-base-layout>