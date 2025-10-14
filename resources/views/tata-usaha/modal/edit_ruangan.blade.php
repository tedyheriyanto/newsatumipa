<!-- Modal -->
<div class="modal modal-lg fade" id="edit_ruangan{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Edit Ruangan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="feather feather-x">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <form action="javascript:void(0)" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-12">
                            <label for="nama_ruangan">Nama Ruangan</label>
                            <input type="text" name="nama_ruangan" id="nama_ruangan{{ $item->id }}"
                                class="form-control form-control-lg" placeholder="e.g. Bangkai Tikus"
                                value="{{ $item->nama_ruangan }}">

                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="form-group col-4">
                            <label for="jenis_gedung">Gedung</label>
                            <input type="text" name="jenis_gedung" id="jenis_gedung{{ $item->id }}"
                                class="form-control form-control-lg" placeholder="e.g. 12.01"
                                value="{{ $item->jenis_gedung }}">
                        </div>
                        <div class="form-group col-4">
                            <label for="kode_ruangan">Kode Ruangan</label>
                            <input type="text" name="kode_ruangan" id="kode_ruangan{{ $item->id }}"
                                class="form-control form-control-lg" placeholder="e.g. 14.20"
                                value="{{ $item->kode_ruangan }}">
                        </div>
                        <div class="form-group col-4">
                             <label for="kapasitas">Kapasitas</label>
                             <input type="text" name="kapasitas" id="kapasitas{{ $item->id }}"
                                 class="form-control form-control-lg" placeholder="e.g. 40" value="{{ $item->kapasitas }}" required>
                         </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group mt-2">
                            <ul class="nav nav-pills mb-3 flex justify-content-center" id="pills-tab" role="tablist">
                                <li class="nav-item shadow-none" role="presentation">
                                    <button class="nav-link active shadow-none" id="pills-home-tab"
                                        data-bs-toggle="pill" data-bs-target="#pills-home{{ $item->id }}"
                                        type="button" role="tab" aria-controls="pills-home"
                                        aria-selected="true">Foto Aset</button>
                                </li>
                                <li class="nav-item shadow-none" role="presentation">
                                    <button class="nav-link shadow-none" id="pills-profile-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-profile{{ $item->id }}" type="button" role="tab"
                                        aria-controls="pills-profile" aria-selected="false">Edit Foto</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-home{{ $item->id }}"
                                    role="tabpanel" aria-labelledby="pills-home-tab">
                                    <img src="{{ ($item->foto) ? asset('uploads/Assets/' . $item->foto) : asset('img/ruangan.jpg') }}" id="foto-view"
                                        class="img-thumbnail rounded mx-auto d-block" alt="">
                                </div>
                                <div class="tab-pane fade" id="pills-profile{{ $item->id }}" role="tabpanel"
                                    aria-labelledby="pills-profile-tab">
                                    <label for="foto">Foto Aset</label>

                                    <input type="file" name="foto" id="foto{{ $item->id }}"
                                        class="form-control form-control-lg">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="px-4 py-2 rounded btn btn-light-dark"
                        id="closeModal{{ $item->id }}" data-bs-dismiss="modal">Tutup</button>
                    <a href="javascript:void(0)" onclick="editRuangan({{ $item->id }})"
                        id="submit{{ $item->id }}" class="btn btn-light-info px-4 py-2 rounded">Edit Aset</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    function editRuangan(id) {
        document.getElementById('submit' + id).disabled = true;
        const url = "ruangan/update/" + id
        const fd = new FormData();
        const nama_ruangan = $("#nama_ruangan" + id).val()
        const jenis_gedung = $("#jenis_gedung" + id).val()
        const kode_ruangan = $("#kode_ruangan" + id).val()
        const kapasitas = $("#kapasitas" + id).val()
        const foto = $("#foto" + id)[0].files[0];
        fd.set("nama_ruangan", nama_ruangan);
        fd.set("jenis_gedung", jenis_gedung);
        fd.set("kode_ruangan", kode_ruangan);
        fd.set("kapasitas", kapasitas);
        foto && fd.set("foto", foto)
        $.ajax({
            url: url,
            type: 'post',
            data: fd,
            beforeSend: function(xhr) {
                xhr.setRequestHeader('X-CSRF-Token', $('meta[name="csrf-token"]').attr(
                    'content'))
            },
            success: function(res) {
                if (res.status === 101) {
                    $("#closeModal" + id).click();
                    swal({
                        title: `Gagal`,
                        text: "Masukkan data dengan format yang benar!",
                        icon: "error",
                        buttons: false,
                    })
                } else {
                    $("#closeModal" + id).click();
                    swal({
                        title: `Berhasil`,
                        text: "Ruangan berhasil diubah.",
                        icon: "success",
                        buttons: false,
                    })
                    refresh()
                }
                document.getElementById('submit' + id).disabled = false;
            },
            error: function(err) {
                console.log(err);
            },
            cache: false,
            contentType: false,
            processData: false,
        });
    }
</script>
