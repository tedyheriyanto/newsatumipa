<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Edit Pengumuman
        </x-slot>
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}" />
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
            <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
            <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
            <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="{{ asset('plugins/global/vendors.min.js') }}"></script>
            <script src="{{ asset('plugins/table/datatable/datatables.js') }}"></script>
            <script src="{{ asset('plugins/table/datatable/button-ext/dataTables.buttons.min.js') }}"></script>
            <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
            @vite(['resources/assets/js/custom.js'])
            @vite(['resources/assets/js/apps/invoice-list.js'])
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
            <style>

            </style>
            <x-widgets.breadcumb :titles="$titles = [ route('admin.pengumuman') =>'Edit Pengumuman']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Edit Pengumuman">
                        @foreach($pengumuman as $pgm)
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark" href="{{ route('admin.pengumuman.show',$pgm->id) }}"> &lt;&lt; Kembali</a>
                            </div>
                        </x-slot:before>
                        <style>
                            .ck-editor__editable {
                                min-height: 150px;
                            }
                        </style>
                        <div class="row" id="cancel-row">


                            <form action="{{ route('admin.pengumuman.update',$pgm->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-4">
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <label for="judul">Judul Pengumuman</label>
                                            <input type="text" class="form-control" id="judul" name="judul" value="{{$pgm->judul_pengumuman}}">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <label for="recipient-name" class="col-form-label">Isi Pengumuman</label>
                                            <textarea class="form-control ckeditor" name="isi" id="isi" required>{{$pgm->isi_pengumuman}}</textarea>
                                        </div>

                                    </div>
                                    <div class="mb-3">
                                        <label for="lampiran" class="form-label">Lampiran</label>
                                        <input class="form-control" type="file" name="files[]" multiple>
                                    </div>
                                </div>

                                <div class="float-end">
                                    <button id="submit-button" type="submit" class="btn btn-warning">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                            <polyline points="17 21 17 13 7 13 7 21" />
                                            <polyline points="7 3 7 8 15 8" />
                                        </svg>
                                        Simpan
                                    </button>
                                </div>


                            </form>

                            @endforeach
                        </div>

                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                <script>
                    ClassicEditor
                        .create(document.querySelector('#isi'))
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

                    let pengumumanData = JSON.parse('<?php echo json_encode($pgm->lampiran); ?>');
                    let lampiranValue = pengumumanData.lampiran;

                    let divElement = document.querySelector('.mb-3');

                    if (lampiranValue) {
                        let newTextNode = document.createTextNode(lampiranValue);
                        divElement.appendChild(newTextNode);
                    }
                    $(document).on('change', '.file-input', function() {


                        var filesCount = $(this)[0].files.length;

                        var textbox = $(this).prev();

                        if (filesCount === 1) {
                            var fileName = $(this).val().split('\\').pop();
                            textbox.text(fileName);
                        } else {
                            textbox.text(filesCount + ' files selected');
                        }
                    });
                </script>
                </x-slot>
</x-base-layout>