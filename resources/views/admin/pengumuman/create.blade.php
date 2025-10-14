<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Tambah Pengumuman
        </x-slot>
        <x-slot:headerFiles>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <meta name="csrf-token" content="{{ csrf_token() }}" />
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
            @vite(['resources/scss/light/assets/elements/alert.scss'])
            @vite(['resources/scss/dark/assets/elements/alert.scss'])

            </x-slot>
            <style>
                #num-of-files {
                    font-weight: 400;
                    text-align: center;
                    margin: 1.25em 0 1.87em 0;
                }

                ul {
                    list-style-type: none;

                }

                .container li {
                    font-weight: 500;
                    background-color: #eff5ff;
                    color: #025bee;
                    position: relative;
                    margin-bottom: 1em;
                    padding: 1.1em 1em;
                    border-radius: 0.3em;
                    display: flex;
                    justify-content: space-between;
                }

                input[type="file"] {
                    display: none;
                }

                label#coba {
                    display: block;
                    position: relative;
                    background-color: #025bee;
                    color: #ffffff;
                    font-size: 1.1em;
                    text-align: center;
                    width: 16em;
                    padding: 1em 0;
                    border-radius: 0.3em;
                    margin: 0 auto 1em auto;
                    cursor: pointer;
                }

                .aktif {
                    border: 0.2em dashed #025bee;
                }

                .ck-editor__editable {
                    min-height: 150px;
                }
            </style>
            <x-widgets.breadcumb :titles="$titles = [ route('admin.pengumuman.create') =>'Tambah Pengumuman']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @elseif ($errors->any())
                <x-widgets.alert type="danger">
                    <x-slot:message>
                        <strong>Gagal!</strong> Terjadi kesalahan saat memproses data
                        <!-- @if ($errors->has('judul_pengumuman'))
                        <li>{{ $errors->first('judul_pengumuman') }}</li>
                        @endif
                        @if ($errors->has('isi_pengumuman'))
                        <li>{{ $errors->first('isi_pengumuman') }}</li>
                        @endif -->
                        <!-- @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach -->
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Tambah">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark" href="{{ route('admin.pengumuman') }}"> &lt;&lt; Kembali</a>
                            </div>
                        </x-slot:before>
                        <div class="row" id="cancel-row">
                            <form action="{{ route('admin.pengumuman.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="pb-2">
                                    <div class="form-group pb-1">
                                        <label for="judul">Judul Pengumuman<span style="color: red;">*</span></label>
                                        <input type="text" class="form-control" id="judul" name="judul_pengumuman" value="{{ old('judul_pengumuman') }}" required>
                                        @error('lampiran.*')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @error('judul_pengumuman')
                                    <!-- <div style="color:#58151C; background-color: #F8BEC3;" class="p-3 mb-2  rounded border border-danger border-1">
                                        <svg style="color: #F8FFFF;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 26 " width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="12" x2="12" y1="8" y2="12" />
                                            <line x1="12" x2="12.01" y1="16" y2="16" />
                                        </svg>
                                        <b>{{ $message }}</b>
                                    </div> -->
                                    <div class="alert alert-arrow-left alert-icon-left alert-light-danger alert-dismissible fade show mb-4" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12" y2="16"></line>
                                        </svg>
                                        <strong>{{ $message }}</strong>
                                    </div>
                                    @enderror
                                </div>

                                <div class="pb-2">
                                    <div class="form-group">
                                        <label for="recipient-name">Isi Pengumuman<span style="color: red;">*</span></label>
                                        <textarea class=" form-control" placeholder="Masukkan isi pengumuman" name="isi_pengumuman" id="isi">{{ old('isi_pengumuman') }}</textarea>
                                    </div>
                                </div>
                                @error('isi_pengumuman')
                                <p style="color: red;">{{ $message }}</p>
                                @enderror
                                <!-- @if ($errors->has('isi_pengumuman'))

                                <x-widgets.alert type="danger">
                                    <x-slot:message>
                                        <p>{{ $errors->first('isi_pengumuman') }}</p>
                                    </x-slot:message>
                                </x-widgets.alert>


                                @endif -->
                                <div class="pb-2">
                                    <label for="recipient-name" class="col-form-label">Lampiran</label>
                                    <div class="container">

                                        <br>
                                        <br>

                                        <input class="form-control" name="lampiran[]" type="file" id="file-input" accept="image/jpeg,image/jpg,image/png,application/pdf" multiple />
                                        <label id="coba" for="file-input" class="btn btn-upload">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 26" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                                <polyline points="17 8 12 3 7 8" />
                                                <line x1="12" x2="12" y1="3" y2="15" />
                                            </svg>
                                            &nbsp; Pilih File
                                        </label>
                                        <div id="num-of-files">Tidak ada file terpilih</div>
                                        <ul id="files-list"></ul>
                                        @error('lampiran')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="float-end">
                                    <button id="submit-button" type="submit" class="btn btn-success">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                            <polyline points="17 21 17 13 7 13 7 21" />
                                            <polyline points="7 3 7 8 15 8" />
                                        </svg>
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>

                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                <script>
                    ClassicEditor
                        .create(document.querySelector('#isi'), {})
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

                    let fileInput = document.getElementById("file-input");
                    let fileList = document.getElementById("files-list");
                    let container = document.querySelector(".container");
                    let numOfFiles = document.getElementById("num-of-files");
                    fileInput.addEventListener("change", () => {
                        fileList.innerHTML = "";
                        numOfFiles.textContent = `${fileInput.files.length} File terpilih`;
                        for (i of fileInput.files) {
                            let reader = new FileReader();
                            let listItem = document.createElement("li");
                            let fileName = i.name;
                            let fileSize = (i.size / 1024).toFixed(1);
                            listItem.innerHTML = `<p>${fileName}</p><p>${fileSize}KB</p>`;
                            if (fileSize >= 1024) {
                                fileSize = (fileSize / 1024).toFixed(1);
                                listItem.innerHTML = `<p>${fileName}</p><p>${fileSize}MB</p>`;
                            }
                            fileList.appendChild(listItem);
                        }
                    });
                    container.addEventListener(
                        "dragenter",
                        (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            container.classList.add("aktif");
                        },
                        false
                    );

                    container.addEventListener(
                        "dragleave",
                        (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            container.classList.remove("aktif");
                        },
                        false
                    );

                    container.addEventListener(
                        "dragover",
                        (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            container.classList.add("aktif");
                        },
                        false
                    );

                    container.addEventListener(
                        "drop",
                        (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            container.classList.remove("aktif");
                            let draggedData = e.dataTransfer;
                            let files = draggedData.files;
                            fileInput.files = files;
                            fileList.innerHTML = "";

                            numOfFiles.textContent = `${files.length} Files Selected`;
                            for (i of files) {
                                let reader = new FileReader();
                                let listItem = document.createElement("li");
                                let fileName = i.name;
                                let fileSize = (i.size / 1024).toFixed(1);
                                listItem.innerHTML = `<p>${fileName}</p><p>${fileSize}KB</p>`;
                                if (fileSize >= 1024) {
                                    fileSize = (fileSize / 1024).toFixed(1);
                                    listItem.innerHTML = `<p>${fileName}</p><p>${fileSize}MB</p>`;
                                }
                                fileList.appendChild(listItem);
                            }
                        },
                        true
                    );
                </script>


                </x-slot>
</x-base-layout>