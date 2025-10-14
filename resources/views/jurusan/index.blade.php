<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Master Jurusan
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

    <x-widgets.breadcumb :titles="$titles = [ route('jurusan.index') =>'Jurusan']" />
    <div class="row layout-top-spacing">
        @if ($message = Session::get('success'))
        <x-widgets.alert>
            <x-slot:message>
                <strong>Selamat!</strong> {{$message}}
            </x-slot:message>
        </x-widgets.alert>
        @endif
        <div class="col-md-12">
            <x-widgets.card-primary title="Index Jurusan">
                <x-slot:before>
                    <div class="float-end">
                        <a class="btn btn-success" href="{{ route('jurusan.create') }}"> Tambah Jurusan</a>
                    </div>
                </x-slot:before>
                <div class="table-responsive">
                    <table class="table table-bordered" aria-describedby="jurusan">
                        <thead>
                            <tr>
                                <th>Nama Jurusan</th>
                                <th style="width:280px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jurusan as $jrs)
                            <tr>
                                <td>{{ $jrs->nama_jurusan }}</td>
                                <td>
                                    <form action="{{ route('jurusan.destroy',$jrs->id) }}" method="POST">

                                        <a class="btn btn-info" href="{{ route('jurusan.show',$jrs->id) }}">Show</a>

                                        <a class="btn btn-primary" href="{{ route('jurusan.edit',$jrs->id) }}">Edit</a>

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Anda Ingin Menghapus')">
                                        Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $jurusan->links('pages-rtl.element.pagination') }}
            </x-widgets.card-primary>
        </div>
    </div>
    <x-slot:footerFiles>
    </x-slot>
</x-base-layout>
