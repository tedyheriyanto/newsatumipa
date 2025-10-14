 <!-- Modal -->
 <div class="modal modal-lg fade" id="peminjaman" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalCenterTitle">Peminjaman Ruangan</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                     <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                         <line x1="18" y1="6" x2="6" y2="18"></line>
                         <line x1="6" y1="6" x2="18" y2="18"></line>
                     </svg>
                 </button>
             </div>
             <form action="javascript:void(0)" method="POST" id="form-tambah" enctype="multipart/form-data">
                 @csrf
                 <div class="modal-body">
                     <div class="form-group col-12">
                         <label for="ruangan_id">Kode Ruangan</label>
                         <select class="form-select-lg form-select" name="ruangan_id" id="ruangan_id">
                             <option value="">-- Pilih --</option>
                             @foreach ($ruangan as $ruang)
                                 <option value="{{ $ruang->id }}">{{ $ruang->kode_ruangan }}</option>
                             @endforeach
                         </select>
                     </div>
                     <div class="row mt-2">
                         <div class="form-group col-6">
                             <label for="mulai">Mulai Peminjaman</label>
                             <input type="datetime-local" name="mulai" id="mulai"
                                 class="form-control form-control-lg" autocomplete="off" placeholder="e.g. Gedung Baru"
                                 required>
                         </div>
                         <div class="form-group col-6">
                             <label for="selesai">Selesai Peminjaman</label>
                             <input type="datetime-local" name="selesai" id="selesai" autocomplete="off"
                                 class="form-control form-control-lg" placeholder="e.g. H1.2" required>
                         </div>

                     </div>
                     <div class="form-group mt-2">
                         <label for="surat_keterangan">Syarat Peminjaman</label>
                         <input type="file" name="surat_keterangan" id="surat_keterangan"
                             class="form-control form-control-lg" autocomplete="off" required>
                     </div>
                 </div>
                 <div class="modal-footer">
                     <button type="button" class="px-4 py-2 rounded btn btn-light-dark" id="closeModal"
                         data-bs-dismiss="modal">Tutup</button>
                     <button type="button" href="javascript:void(0)"onclick="tambahruangan()" id="submit"
                         class="btn btn-light-info px-4 py-2 rounded">Tambahkan</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
 <script type="text/javascript">
     function tambahruangan() {
         document.getElementById('submit').disabled = true;
         const url = "dosen-peminjaman-ruangan/create"
         const fd = new FormData();
         const ruangan_id = $("#ruangan_id").val()
         const mulai = $("#mulai").val()
         const selesai = $("#selesai").val()
         const surat_keterangan = $("#surat_keterangan")[0].files[0];
         fd.set("ruangan_id", ruangan_id);
         fd.set("mulai", mulai);
         fd.set("selesai", selesai);
         fd.set("surat_keterangan", surat_keterangan);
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
                         text: "Ajuan peminjaman ruangan berhasil dikirim, silahkan tunggu konfirmasi dari wakil Dekan!",
                         icon: "success",
                         buttons: false,
                     })
                     setTimeout(function() {
                         window.location.href = "/dosen/daftar-peminjaman";
                     }, 1500);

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
