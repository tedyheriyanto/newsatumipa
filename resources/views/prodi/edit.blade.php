<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Master prodi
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

            <x-widgets.breadcumb :titles="$titles = [ route('prodi.index') =>'prodi']" />
            <div class="row layout-top-spacing">
                @if ($errors->any())
                <x-widgets.alert type="danger">
                    <x-slot:message>
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Edit Program Studi">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-info" href="{{ route('prodi.index') }}"> &lt;&lt; Kembali</a>
                            </div>
                        </x-slot:before>
                        <form action="{{route('prodi.update',$prodi->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row mb-4">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <label for="nama_prodi">Nama Program Studi</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="nama_prodi"
                                            name="nama_prodi"
                                            value="{{ $prodi->nama_prodi }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                    <label for="nama_prodi">Jurusan</label>
                                        <select class="form-select" aria-label="Default select example" name="id_jurusan" id="id_jurusan">
                                            @foreach($jurusan as $jrs)
                                            <option value="{{$jrs->id}}" {{($jrs->id == $prodi->id_jurusan) ? 'selected' : ''}}>{{$jrs->nama_jurusan}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <button type="submit" class="btn btn-warning">Ubah</button>
                                </div>
                            </div>

                        </form>

                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
            </x-slot:footerFiles>
</x-base-layout>
