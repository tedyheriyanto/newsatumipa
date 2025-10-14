<!-- Modal -->
<div class="modal fade modal-xl" id="edit-jadwal{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Edit Aset</h5>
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
                        <div class="form-group col-6">
                            <label for="nama_makul">Nama Mata Kuliah</label>
                            <input type="text" name="nama_makul" id="nama_makul{{ $item->id }}"
                            class="form-control form-control-lg" placeholder="e.g. Bangkai Tikus"
                            value="{{ $item->nama_makul }}">
                            
                        </div>
                        <div class="form-group col-6">
                            <label for="kategori_id">Hari</label>
                            <select class="form-select-lg form-select" name="hari" id="hari{{ $item->id }}"> 
                               <option value="0" @if ($item->hari == "0") {{ 'selected' }} @endif>Senin</option>
                               <option value="1" @if ($item->hari == "1") {{ 'selected' }} @endif>Selasa</option>
                               <option value="2" @if ($item->hari == "2") {{ 'selected' }} @endif>Rabu</option>
                               <option value="3" @if ($item->hari == "3") {{ 'selected' }} @endif>Kamis</option>
                               <option value="4" @if ($item->hari == "4") {{ 'selected' }} @endif>Jumat</option>
                               <option value="5" @if ($item->hari == "5") {{ 'selected' }} @endif>Sabtu</option>
                               <option value="6" @if ($item->hari == "6") {{ 'selected' }} @endif>Minggu</option>
                           </select>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="form-group col-3">
                            <label for="jam_mulai">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="jam_mulai{{ $item->id }}" class="form-control form-control-lg"
                                placeholder="e.g. 12.01" value="{{$item->jam_mulai}}">
                       </div>
                        <div class="form-group col-3">
                            <label for="jam_selesai">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="jam_selesai{{ $item->id }}"
                                class="form-control form-control-lg" placeholder="e.g. 14.20" value="{{$item->jam_selesai}}" >
                        </div>
                        <div class="form-group col-3">
                           <label for="ruangan_id">Ruangan</label>
                           <select class="form-select-lg form-select" name="ruangan_id" id="ruangan_id{{ $item->id }}">
                               @foreach ($ruangan as $ruangan)
                               <option {{ $ruangan->id === $ruangan->id ? 'selected' : '' }}
                                   value="{{ $ruangan->id }}">{{ $ruangan->nama_ruangan }}</option>
                               @endforeach
                               
                           </select>
                       </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="px-4 py-2 rounded btn btn-light-dark" id="closeModal{{ $item->id }}"
                        data-bs-dismiss="modal">Tutup</button>
                    <a href="javascript:void(0)" onclick="editJadwal({{ $item->id }})" id="submit{{ $item->id }}"
                        class="btn btn-light-info px-4 py-2 rounded">Edit Aset</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    function editJadwal(id) {
         document.getElementById('submit' + id).disabled = true;
         const url = "jadwal/edit/" + id
         const fd = new FormData();
         const nama_makul = $("#nama_makul" + id).val()
         const hari = $("#hari" + id).val()
         const jam_mulai = $("#jam_mulai" + id).val()
         const jam_selesai = $("#jam_selesai" + id).val()
         const ruangan_id = $("#ruangan_id" + id).val()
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
                         text: "Jadwal berhasil diubah.",
                         icon: "success",
                         buttons: false,
                     })
                     getTableAset()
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
