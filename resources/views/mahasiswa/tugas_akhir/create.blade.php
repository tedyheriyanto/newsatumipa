<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Pendaftaran Mahasiswa
        </x-slot>
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}" />
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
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
            </style>
            <x-widgets.breadcumb :titles="$titles = ['Daftar Tugas Akhir']" />
            <div class="row layout-top-spacing">
                @if ($message = Session::get('success'))
                <x-widgets.alert>
                    <x-slot:message>
                        <strong>Selamat!</strong> {{$message}}
                    </x-slot:message>
                </x-widgets.alert>
                @endif
                <div class="col-md-12">
                    <x-widgets.card-primary title="Daftar">
                        <x-slot:before>
                            <div class="float-end">
                                <a class="btn btn-dark batal"> &lt;&lt; Kembali</a>
                            </div>
                        </x-slot:before>
                        <div class="row" id="cancel-row">
                            <form action="{{ route('mahasiswa.store.tugas.akhir') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-4">
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <label for="judul" class="col-form-label">Judul Tugas Akhir</label>
                                            <input type="text" class="form-control" id="judul" name="judul" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <label for="bidangMinat" class="col-form-label">Bidang Minat</label>
                                            <select name="bidangMinat" id="bidangMinat" class="form-select" required>
                                                <option value="">Pilih Bidang Minat</option>
                                                @foreach ($minat as $mnt)
                                                <option value="{{$mnt->id}}">{{$mnt->minat}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <label for="pembimbing1" class="col-form-label">Dosen Pembimbing 1</label>
                                            <select name="dospem1" id="pembimbing1" class="form-select" required>
                                                <option value="">Pilih Dosen</option>
                                                @foreach ($dosen as $dsn)
                                                <option value="{{$dsn->id}}">{{$dsn->nama_dosen}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <label for="pembimbing2" class="col-form-label">Dosen Pembimbing 2</label>
                                            <select name="dospem2" id="pembimbing2" class="form-select" required>
                                                <option value="">Pilih Dosen</option>
                                                @foreach ($dosen as $dsn)
                                                <option value="{{$dsn->id}}">{{$dsn->nama_dosen}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <label for="recipient-name" class="col-form-label ">Lampiran</label>
                                            <div class="container">
                                                <br>
                                                <br>
                                                <input class="form-control" name="files[]" type="file" id="file-input" multiple>
                                                <label id="coba" for="file-input" class="btn btn-upload">
                                                    <i class="fa-solid fa-arrow-up-from-bracket"></i>
                                                    &nbsp; Pilih File
                                                </label>
                                                <div id="num-of-files">Tidak ada file terpilih</div>
                                                <ul id="files-list"></ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="float-end">
                                    <button type="submit" id="submit-button" class="btn btn-success">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                            <polyline points="17 21 17 13 7 13 7 21" />
                                            <polyline points="7 3 7 8 15 8" />
                                        </svg>Simpan</button>
                                </div>


                            </form>
                        </div>

                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                <script>
                    const pembimbing1Select = document.getElementById('pembimbing1');
                    const pembimbing2Select = document.getElementById('pembimbing2');

                    const updateOptions = (select1, select2) => {
                        const selectedValue = select1.value;
                        Array.from(select2.options).forEach(option => {
                            option.disabled = option.value === selectedValue;
                            option.style.backgroundColor = option.disabled ? 'darkgray' : '';
                            option.style.color = option.disabled ? 'white' : '';
                        });
                    };

                    pembimbing1Select.addEventListener('change', () => updateOptions(pembimbing1Select, pembimbing2Select));
                    pembimbing2Select.addEventListener('change', () => updateOptions(pembimbing2Select, pembimbing1Select));

                    // Initial setup
                    updateOptions(pembimbing1Select, pembimbing2Select);
                    updateOptions(pembimbing2Select, pembimbing1Select);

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
                    $(document).on('click', '.batal', function() {
                        var judulValue = $("#judul").val();
                        var bidangMinatValue = $("#bidangMinat").val();
                        var pembimbing1Value = $("#pembimbing1").val();
                        var pembimbing2Value = $("#pembimbing2").val();
                        var fileInputValue = $("#file-input").val();
                        if (judulValue !== "" || bidangMinatValue !== "" || pembimbing1Value !== "" || pembimbing2Value !== "" || fileInputValue !== "") {
                            swal({
                                title: 'Apakah anda yakin?',
                                text: "Segala perubahan tidak akan disimpan",
                                icon: "warning",
                                buttons: true,
                                dangerMode: true,
                            }).then((batal) => {
                                if (batal) {
                                    window.location.href = "{{ route('mahasiswa.index.tugas.akhir') }}";
                                }
                            });
                        } else {
                            window.location.href = "{{ route('mahasiswa.index.tugas.akhir') }}";
                        }

                    });
                </script>


                </x-slot>
</x-base-layout>