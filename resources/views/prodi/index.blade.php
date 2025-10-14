<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Master Prodi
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

    <x-widgets.breadcumb :titles="$titles = [ route('prodi.index') =>'Program Studi']" />
    <div class="row layout-top-spacing">
        @if ($message = Session::get('success'))
        <x-widgets.alert>
            <x-slot:message>
                <strong>Selamat!</strong> {{$message}}
            </x-slot:message>
        </x-widgets.alert>
        @endif
        <div class="col-md-12">
            <x-widgets.card-primary title="Index Program Studi">
                <x-slot:before>
                    <div class="float-end">
                        <a class="btn btn-success" href="{{ route('prodi.create') }}"> Tambah Prodi</a>
                    </div>
                </x-slot:before>
                <div class="table-responsive">
                    <table class="table table-bordered" aria-describedby="prodi">
                        <thead>
                            <tr>
                                <th>Nama Prodi</th>
                                <th>Jurusan</th>
                                <th style="width:280px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($prodi as $prd)
                            <tr>
                                <td>{{ $prd->nama_prodi }}</td>
                                <td>{{ $prd->jurusan->nama_jurusan }}</td>
                                <td>
                                    <form action="{{ route('prodi.destroy',$prd->id) }}" method="POST">

                                        <a class="btn btn-info" href="{{ route('prodi.show',$prd->id) }}">Lihat</a>
                                        <a class="btn btn-primary" href="{{ route('prodi.edit',$prd->id) }}">Ubah</a>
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
                {{ $prodi->links('pages-rtl.element.pagination') }}
            </x-widgets.card-primary>
        </div>
    </div>
    <x-slot:footerFiles>
    </x-slot>
</x-base-layout>
