<!-- Modal -->
<div class="modal fade modal-lg" id="keranjang{{ $item->id }}" tabindex="1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Masukkan Keranjang</h5>
                <h5 class="modal-title" id="exampleModalCenterTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="feather feather-x">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <form method="POST" id="form-keranjang{{ $item->id }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-6">
                            <label for="tanggal_pinjam">Tanggal Peminjaman</label>
                            <input type="date" class="form-control" id="tanggal_pinjam{{ $item->id }}"
                                name="tanggal_pinjam" required>
                        </div>
                        <div class="form-group col-6">
                            <label for="tanggal_harus_kembali">Tanggal Pengembalian</label>
                            <input type="date" class="form-control" id="tanggal_harus_kembali{{ $item->id }}"
                                name="tanggal_harus_kembali" required>
                        </div>
                    </div>
                    <div class="form-group mt-2">
                        <label for="keterangan_keperluan">Keterangan Keperluan</label>
                        <input type="text" class="form-control" name="keterangan_keperluan"
                            id="keterangan_keperluan{{ $item->id }}" placeholder="e.g. Untuk dihidupkan kembali"
                            required>
                    </div>
                    <div class="row mt-2">
                        <div class="form-group col-4">
                            <label for="jumlah">Jumlah</label>
                            <input type="number" class="form-control" name="jumlah" id="jumlah{{ $item->id }}"
                                placeholder="e.g. 1" required>
                        </div>
                        <div class="form-group col-8">
                                <label for="surat_keterangan">Surat Keterangan</label>
                                <span class="text-small text-sm small text-danger">*Format PDF</span>
                            <input type="file" class="form-control" accept="application/pdf" name="surat_keterangan"
                                id="surat_keterangan{{ $item->id }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-dark" data-bs-dismiss="modal"
                        id="closeModal{{ $item->id }}">Tutup</button>
                    <button type="submit" onclick="submitCart({{ $item->id }})" id="kirim{{ $item->id }}"
                        class="btn btn-light-success">
                        Masukkan Keranjang</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    $.ajaxSetup({
         headers: {
             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         }
     });
</script>
<script type="text/javascript">
    function submitCart(id) {
        document.getElementById('kirim'+id).disabled = true;
         const url = "keranjang/store/" + id
         const fd = new FormData();
         const tanggal_pinjam = $("#tanggal_pinjam" + id).val()
         const tanggal_harus_kembali = $("#tanggal_harus_kembali" + id).val()
         const keterangan_keperluan = $("#keterangan_keperluan" + id).val()
         const jumlah = $("#jumlah" + id).val()
         const surat_keterangan = $("#surat_keterangan" + id)[0].files[0];
         fd.set("tanggal_pinjam", tanggal_pinjam);
         fd.set("tanggal_harus_kembali", tanggal_harus_kembali);
         fd.set("keterangan_keperluan", keterangan_keperluan);
         fd.set("jumlah", jumlah);
         fd.set("surat_keterangan", surat_keterangan);
         $.ajax({
             url: url,
             method: 'post',
             data: fd,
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
                     $("#tanggal_pinjam" + id).val('')
                     $("#tanggal_harus_kembali" + id).val('')
                     $("#keterangan_keperluan" + id).val('')
                     $("#jumlah" + id).val('')
                     $("#surat_keterangan" + id).val('')
                     swal({
                         title: `Berhasil`,
                         text: "Aset ditambahkan ke keranjang",
                         icon: "success",
                         buttons: false,
                     })
                 }
                 document.getElementById('kirim'+id).disabled = false;
             },
             error: function(err) {
                 console.log(err);
                 document.getElementById('kirim'+id).disabled = false;
             },
             cache: false,
             contentType: false,
             processData: false,
         });
     }
</script>
