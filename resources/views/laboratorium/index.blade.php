<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Master Laboratorium
    </x-slot>
    <x-slot:headerFiles>
    <!--  BEGIN CUSTOM STYLE FILE  -->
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

    <x-widgets.breadcumb :titles="$titles = [ route('laboratorium.index') =>'Laboratorium']" />
    <div class="row layout-top-spacing">
        @if ($message = Session::get('success'))
        <x-widgets.alert>
            <x-slot:message>
                <strong>Selamat!</strong> {{$message}}
            </x-slot:message>
        </x-widgets.alert>
        @endif
        <div class="col-md-12">
            <x-widgets.card-primary title="Index Laboratorium">
                <x-slot:before>
                    <div class="float-end">
                        <a class="btn btn-success" href="{{ route('laboratorium.create') }}"> Tambah laboratorium</a>
                    </div>
                </x-slot:before>
                <div class="table-responsive">
                    <table class="table table-bordered" aria-describedby="laboratorium">
                        <thead>
                            <tr>
                                <th>Nama laboratorium</th>
                                <th>Program Studi</th>
                                <th style="width:280px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laboratorium as $lab)
                            <tr>
                                <td>{{ $lab->nama_lab }}</td>
                                <td>{{ $lab->prodi->nama_prodi }}</td>
                                <td>
                                    <form action="{{ route('laboratorium.destroy',$lab->id) }}" method="POST">

                                        <a class="btn btn-info" href="{{ route('laboratorium.show',$lab->id) }}">Lihat</a>
                                        <a class="btn btn-primary" href="{{ route('laboratorium.edit',$lab->id) }}">Ubah</a>
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Anda Ingin Menghapus')">
                                        Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $laboratorium->links('pages-rtl.element.pagination') }}
            </x-widgets.card-primary>
        </div>
    </div>
    <x-slot:footerFiles>
    </x-slot>
</x-base-layout>
