<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Master laboratorium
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

            <x-widgets.breadcumb :titles="$titles = [ route('laboratorium.index') =>'Laboratorium','Ubah']" />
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
                    <x-widgets.card-primary title="Edit Laboratorium">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-info" href="{{ route('laboratorium.index') }}"> &lt;&lt; Kembali</a>
                            </div>
                        </x-slot:before>
                        <form action="{{route('laboratorium.update',$laboratorium->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row mb-4">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <label for="nama_lab">Nama Laboratorium</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="nama_lab"
                                            name="nama_lab"
                                            value="{{ $laboratorium->nama_lab }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                    <label for="prodi_id">Program Studi</label>
                                        <select class="form-select" aria-label="Default select example" name="prodi_id" id="prodi_id">
                                            @foreach($prodi as $prd)
                                            <option value="{{$prd->id}}" {{($prd->id == $laboratorium->prodi_id) ? 'selected' : ''}}>{{$prd->nama_prodi}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                    <label for="kalab_id">Kepala Laboratorium</label>
                                        <select class="form-select" aria-label="Default select example" name="kalab_id" id="kalab_id">
                                            @foreach($kalab as $klb)
                                            <option value="{{$klb->id}}" {{($klb->id == $laboratorium->kalab_id) ? 'selected' : ''}}>{{$klb->nama_dosen}}</option>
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
