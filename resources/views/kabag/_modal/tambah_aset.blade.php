
<!-- Modal -->
<div class="modal modal-lg fade" id="tambah_aset" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Tambah Aset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="feather feather-x">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <form action="javascript:void(0)" method="POST" id="form-tambah" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-6">
                            <label for="laboratorium_id">laboratorium</label>
                            <select class="form-select-lg form-select" name="laboratorium_id" id="laboratorium_id">
                                <option value="">-- Pilih --</option>
                                @foreach ($_lab as $lab)
                                <option value="{{ $lab->id }}">{{ $lab->nama_lab }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-6">
                            <label for="kategori_id">Kategori</label>
                            <select class="form-select-lg form-select" name="kategori_id" id="kategori_id">
                                <option value="">-- Pilih --</option>
                                @foreach ($_kategori as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="form-group col-8">
                            <label for="nama_aset">Nama Aset</label>
                            <input type="text" name="nama_aset" id="nama_aset" class="form-control form-control-lg"
                                placeholder="e.g. Bangkai Tikus" required>
                        </div>
                        <div class="form-group col-4">
                            <label for="jumlah_aset">Jumlah Aset</label>
                            <input type="number" name="jumlah_aset" id="jumlah_aset"
                                class="form-control form-control-lg" placeholder="e.g. 12" required>
                        </div>

                    </div>
                    <div class="form-group mt-2">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" id="deskripsi" cols="30" rows="10"
                            placeholder="e.g. Tulis detail penggunaan" required></textarea>
                    </div>
                    <div class="form-group mt-2">
                        <label for="foto">Foto Aset</label>
                        <input type="file" accept="image/*" name="foto" id="foto" class="form-control form-control-lg"
                            required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="px-4 py-2 rounded btn btn-light-dark" id="closeModal"
                        data-bs-dismiss="modal">Tutup</button>
                    <button type="button" href="javascript:void(0)" onclick="tambahAset()" id="submit"
                        class="btn btn-light-info px-4 py-2 rounded">Tambahkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    function tambahAset() {
         document.getElementById('submit').disabled = true;
         const url = "asset/store"
         const fd = new FormData();
         const laboratorium_id = $("#laboratorium_id").val()
         const kategori_id = $("#kategori_id").val()
         const nama_aset = $("#nama_aset").val()
         const jumlah_aset = $("#jumlah_aset").val()
         const deskripsi = $("#deskripsi").val()
         const foto = $("#foto")[0].files[0];
         fd.set("laboratorium_id", laboratorium_id);
         fd.set("kategori_id", kategori_id);
         fd.set("nama_aset", nama_aset);
         fd.set("jumlah_aset", jumlah_aset);
         fd.set("deskripsi", deskripsi);
         fd.set("foto", foto);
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
                     swal({
                         title: `Gagal`,
                         text: "Masukkan data dengan format yang benar!",
                         icon: "error",
                         buttons: false,
                     })
                 } else {
                     swal({
                         title: `Berhasil`,
                         text: "Aset berhasil ditambahkan",
                         icon: "success",
                         buttons: false,
                     })
                     getTableAset()
                 }
                $("#closeModal").click();
                 document.getElementById('submit').disabled = false;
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

