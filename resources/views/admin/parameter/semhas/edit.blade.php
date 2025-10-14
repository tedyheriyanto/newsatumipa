<x-base-layout :scrollspy="false">
    <x-slot:pageTitle>
        Parameter Semhas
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
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
            </x-slot>
            <style>
                .ck-editor__editable {
                    min-height: 150px;
                }
            </style>
            <x-widgets.breadcumb :titles="$titles = ['Parameter Seminar Hasil']" />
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
                    <x-widgets.card-primary title="Ubah Parameter">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark" href="{{ route('admin.index.parameter.semhas') }}"> &lt;&lt; Kembali</a>
                            </div>
                        </x-slot:before>
                        @foreach($parameter as $prm)
                        <form action="{{ route('admin.update.parameter.semhas',$prm->id) }}" method="POST">
                            @csrf
                            <div class="row mb-2">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <label for="indikator" class="col-form-label">Indikator</label>
                                        <textarea class="form-control" name="indikator" id="indikator" required>{{$prm->indikator}}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class=" row mb-4">
                                <div class="col-xs-12 col-sm-12 col-md-12 pt-4">
                                    <div class="form-group">
                                        <label for="persentase">Persentase</label>
                                        <input type="number" max="100" class="form-control" id="persentase" name="persentase" value="{{$prm->persentase}}" required>
                                    </div>

                                </div>
                            </div>

                            <div class="float-end">
                                <button type="submit" id="submit-button" class="btn btn-warning">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                        <polyline points="17 21 17 13 7 13 7 21" />
                                        <polyline points="7 3 7 8 15 8" />
                                    </svg>
                                    Simpan</button>
                            </div>

                        </form>
                        @endforeach
                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>

                <script type="text/javascript">
                    ClassicEditor
                        .create(document.querySelector('#indikator'))
                        .then(editor => {
                            console.log(editor);
                        })
                        .catch(error => {
                            console.error(error);
                        });

                    $(document).ready(function() {
                        $("#submit-button").click(function() {
                            var form = $(this).closest('form');
                            var isValid = true;

                            // Check if any input fields are empty
                            form.find(':input').each(function() {
                                if ($(this).prop('required') && $(this).val() === '') {
                                    isValid = false;
                                    return false; // Break out of the each loop
                                }
                            });

                            // If the form data is valid, submit the form
                            if (isValid) {
                                var btn = $(this);
                                btn.html('<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span role="status">&ensp;Tunggu...</span>');
                                btn.prop('disabled', true);
                                form.submit();
                            } else {
                                // Show an error message to the user, e.g., "Please fill out all required fields"
                            }
                        });
                    });
                </script>
            </x-slot:footerFiles>
</x-base-layout>