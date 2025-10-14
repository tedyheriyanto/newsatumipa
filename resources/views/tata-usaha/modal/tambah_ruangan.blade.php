 <!-- Modal -->
 <div class="modal modal-lg fade" id="tambah_ruangan" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalCenterTitle">Tambah Ruangan</h5>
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
                     <div class="row">
                         <div class="form-group col-12">
                             <label for="nama_ruangan">Nama Ruangan</label>
                             <input type="text" name="nama_ruangan" id="nama_ruangan" class="form-control form-control-lg" autocomplete="off"
                                 placeholder="e.g. Mipa lantai 3" required>
                         </div>
                     </div>
                     <div class="row mt-2">
                         <div class="form-group col-4">
                             <label for="jenis_gedung">Gedung</label>
                             <input type="text" name="jenis_gedung" id="jenis_gedung" class="form-control form-control-lg" autocomplete="off"
                                 placeholder="e.g. Gedung Baru" required>
                         </div>
                         <div class="form-group col-4">
                             <label for="kode_ruangan">Kode Ruangan</label>
                             <input type="text" name="kode_ruangan" id="kode_ruangan" autocomplete="off"
                                 class="form-control form-control-lg" placeholder="e.g. H1.2" required>
                         </div>
                         <div class="form-group col-4">
                             <label for="kapasitas">Kapasitas</label>
                             <input type="text" name="kapasitas" id="kapasitas" autocomplete="off"
                                 class="form-control form-control-lg" placeholder="e.g. 40" required>
                         </div>

                     </div>
                     <div class="form-group mt-2">
                         <label for="foto">Foto Ruangan</label>
                         <input type="file" name="foto" id="foto" class="form-control form-control-lg" autocomplete="off"
                             required>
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
         const url = "ruangan/create"
         const fd = new FormData();
         const nama_ruangan = $("#nama_ruangan").val()
         const jenis_gedung = $("#jenis_gedung").val()
         const kode_ruangan = $("#kode_ruangan").val()
         const kapasitas = $("#kapasitas").val()
         const foto = $("#foto")[0].files[0];
         fd.set("nama_ruangan", nama_ruangan);
         fd.set("jenis_gedung", jenis_gedung);
         fd.set("kode_ruangan", kode_ruangan);
         fd.set("kapasitas", kapasitas);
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
                         text: "Ruangan berhasil ditambahkan",
                         icon: "success",
                         buttons: false,
                     })
                     refresh()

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
