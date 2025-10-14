 <!-- Modal -->
 <div class="modal modal-lg fade" id="tambah-jadwal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalCenterTitle">Tambah Jadwal</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                     <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                         <line x1="18" y1="6" x2="6" y2="18"></line>
                         <line x1="6" y1="6" x2="18" y2="18"></line>
                     </svg>
                 </button>
             </div>
             <form action="javascript:void(0)" method="POST" id="form-tambah">       
                @csrf
                 <div class="modal-body">
                     <div class="row">
                         <div class="form-group col-6">
                             <label for="nama_makul">Nama Mata Kuliah</label>
                                <input type="text" name="nama_makul" id="nama_makul"
                                class="form-control form-control-lg" placeholder="e.g. Nama Mata Kuliah" required>
                             
                         </div>
                         <div class="form-group col-6">
                             <label for="kategori_id">Hari</label>
                             <select class="form-select-lg form-select" name="hari" id="hari">
                                 <option value="">-- Pilih --</option>
                                    <option value="0">Senin</option>
                                    <option value="1">Selasa</option>
                                    <option value="2">Rabu</option>
                                    <option value="3">Kamis</option>
                                    <option value="4">Jumat</option>
                                    <option value="5">Sabtu</option>
                                    <option value="6">Minggu</option>
                             </select>
                         </div>
                     </div>
                     <div class="row mt-2">
                         <div class="form-group col-3">
                             <label for="jam_mulai">Jam Mulai</label>
                             <input type="time" name="jam_mulai" id="jam_mulai" class="form-control form-control-lg"
                                 placeholder="e.g. 12:40" required>
                        </div>
                         <div class="form-group col-3">
                             <label for="jam_selesai">Jam Selesai</label>
                             <input type="time" name="jam_selesai" id="jam_selesai"
                                 class="form-control form-control-lg" placeholder="e.g. 14:50" required>
                         </div>
                         <div class="form-group col-3">
                            <label for="ruangan_id">Ruangan</label>
                            <select class="form-select-lg form-select" name="ruangan_id" id="ruangan_id">
                                <option value="">-- Pilih --</option>
                                @foreach ($ruangan as $ruangan)
                                    <option value="{{ $ruangan->id }}">{{ $ruangan->nama_ruangan }}</option>
                                @endforeach
                            </select>
                        </div>

                     </div>
                 </div>
                 <div class="modal-footer">
                     <button type="button" class="px-4 py-2 rounded btn btn-light-dark" id="closeModal"
                         data-bs-dismiss="modal">Tutup</button>
                         <button type="button" href="javascript:void(0)"onclick="tambahjadwal()" id="submit"
                         class="btn btn-light-info px-4 py-2 rounded">Tambahkan</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
 <script type="text/javascript">
     function tambahjadwal() {
         document.getElementById('submit').disabled = true;
         const url = "jadwal/tambah"
         const fd = new FormData();
         const nama_makul = $("#nama_makul").val()
         const hari = $("#hari").val()
         const jam_mulai = $("#jam_mulai").val()
         const jam_selesai = $("#jam_selesai").val()
         const ruangan_id = $("#ruangan_id").val()

         fd.set("nama_makul", nama_makul);
         fd.set("hari", hari);
         fd.set("jam_mulai", jam_mulai);
         fd.set("jam_selesai", jam_selesai);
         fd.set("ruangan_id", ruangan_id);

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
                         text: "Jadwal berhasil ditambahkan",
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
