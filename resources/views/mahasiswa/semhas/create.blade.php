<x-base-layout :scrollspy="false">

    <x-slot:pageTitle>
        Pendaftaran Semhas
        </x-slot>
        <x-slot:headerFiles>
            <meta name="csrf-token" content="{{ csrf_token() }}" />
            <!-- Datatables -->
            <link href="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-1.13.8/fh-3.4.0/datatables.min.css" rel="stylesheet">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
            <script src="https://cdn.datatables.net/v/bs5/jq-3.7.0/dt-1.13.8/fh-3.4.0/datatables.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.7.0.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
            <!-- Ajax -->
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
            @vite(['resources/scss/light/assets/elements/alert.scss'])
            @vite(['resources/scss/dark/assets/elements/alert.scss'])
            </x-slot>
            <style>
                #num-of-files {
                    font-weight: 400;
                    text-align: center;
                    margin: 1.25em 0 1.87em 0;
                }

                #num-of-proposal {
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
            <x-widgets.breadcumb :titles="$titles = ['Seminar Hasil']" />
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
                            <form action="{{ route('mahasiswa.store.semhas') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row mb-4">
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <label for="judul" class="col-form-label">Judul Tugas Akhir</label>
                                            <select id="judul" name="judul" class="form-select" required>
                                                <option value="">--Pilih Judul--</option>
                                                @foreach ($judul as $jdl)
                                                <option value="{{$jdl->judul}}">{{$jdl->judul}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <label for="recipient-name" class="col-form-label ">Tanggal Pelaksanaan</label>
                                            <input type="date" class="form-control text-capitalize" name="tanggal" id="tanggal">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <label for="recipient-name" class="col-form-label ">File Proposal</label>
                                            <div class="container prop">

                                                <br>
                                                <br>

                                                <input class="form-control" name="proposal[]" type="file" id="proposal-input" multiple required>
                                                <label id="coba" for="proposal-input" class="btn btn-upload">
                                                    <i class="fa-solid fa-arrow-up-from-bracket"></i>
                                                    &nbsp; Pilih File Proposal
                                                </label>
                                                <div id="num-of-proposal">Tidak ada file terpilih</div>
                                                <ul id="proposal-list"></ul>
                                            </div>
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
                                                    &nbsp; Pilih File Lampiran
                                                </label>
                                                <div id="num-of-files">Tidak ada file terpilih</div>
                                                <ul id="files-list"></ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="float-end">
                                    <button id="submit-button" type="submit" class="btn btn-success">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                            <polyline points="17 21 17 13 7 13 7 21" />
                                            <polyline points="7 3 7 8 15 8" />
                                        </svg>
                                        Simpan</button>
                                </div>
                            </form>
                        </div>

                    </x-widgets.card-primary>
                </div>
            </div>
            <x-slot:footerFiles>
                <script>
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
                    let fileProposal = document.getElementById("proposal-input");
                    let proposalList = document.getElementById("proposal-list");
                    let prop = document.querySelector(".prop");
                    let numOfProposal = document.getElementById("num-of-proposal");

                    fileProposal.addEventListener("change", () => {
                        proposalList.innerHTML = "";
                        numOfProposal.textContent = `${fileProposal.files.length} File terpilih`;
                        for (i of fileProposal.files) {
                            let reader = new FileReader();
                            let listItem = document.createElement("li");
                            let fileName = i.name;
                            let fileSize = (i.size / 1024).toFixed(1);
                            listItem.innerHTML = `<p>${fileName}</p><p>${fileSize}KB</p>`;
                            if (fileSize >= 1024) {
                                fileSize = (fileSize / 1024).toFixed(1);
                                listItem.innerHTML = `<p>${fileName}</p><p>${fileSize}MB</p>`;
                            }
                            proposalList.appendChild(listItem);
                        }
                    });
                    prop.addEventListener(
                        "dragenter",
                        (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            prop.classList.add("aktif");
                        },
                        false
                    );

                    prop.addEventListener(
                        "dragleave",
                        (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            prop.classList.remove("aktif");
                        },
                        false
                    );

                    prop.addEventListener(
                        "dragover",
                        (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            prop.classList.add("aktif");
                        },
                        false
                    );

                    prop.addEventListener(
                        "drop",
                        (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            prop.classList.remove("aktif");
                            let draggedData = e.dataTransfer;
                            let files = draggedData.files;
                            fileProposal.files = files;
                            proposalList.innerHTML = "";

                            numOfProposal.textContent = `${files.length} Files Selected`;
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
                                proposalList.appendChild(listItem);
                            }
                        },
                        true
                    );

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

                    $(document).on('click', '.batal', function() {
                        var judulValue = $("#judul").val();
                        var tanggalValue = $("#tanggal").val();
                        var proposalInputValue = $("#proposal-input").val();
                        var fileInputValue = $("#file-input").val();
                        if (judulValue !== "" || tanggalValue !== "" || fileInputValue !== "" || proposalInputValue !== "") {
                            Swal.fire({
                                title: 'Apakah anda yakin?',
                                text: "Segala perubahan tidak akan disimpan",
                                icon: "warning",
                                confirmButtonText: "Ya",
                                cancelButtonText: "Tidak",
                                showCancelButton: true,
                                confirmButtonColor: "#28A745",
                                cancelButtonColor: "#d33",
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ route('mahasiswa.index.semhas') }}";
                                }
                            });
                        } else {
                            window.location.href = "{{ route('mahasiswa.index.semhas') }}";
                        }

                    });
                </script>


                </x-slot>
</x-base-layout>