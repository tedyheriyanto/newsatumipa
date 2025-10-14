<!-- Modal -->
<div class="modal modal-lg fade" id="edit_peminjaman{{ $item->id }}" tabindex="-1" role="dialog"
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
                        <div class="form-group col-6">
                            <label for="mulai">Mulai </label>
                            <input type="datetime-local" name="mulai" id="mulai{{ $item->id }}"
                                class="form-control form-control-lg" 
                                value="{{ $item->mulai }}">
                        </div>
                        <div class="form-group col-6">
                            <label for="selesai">Selesai </label>
                            <input type="datetime-local" name="selesai" id="selesai{{ $item->id }}"
                                class="form-control form-control-lg" 
                                value="{{ $item->selesai }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="px-4 py-2 rounded btn btn-light-dark"
                        id="closeModal{{ $item->id }}" data-bs-dismiss="modal">Tutup</button>
                    <a href="javascript:void(0)" onclick="editRuangan({{ $item->id }})"
                        id="submit{{ $item->id }}" class="btn btn-light-info px-4 py-2 rounded">Edit Peminjaman</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    function editRuangan(id) {
        document.getElementById('submit' + id).disabled = true;
        const url = "peminjaman-ruangan/edit/" + id
        const fd = new FormData();
        const selesai = $("#selesai" + id).val()
        const mulai = $("#mulai" + id).val()
        fd.set("selesai", selesai);
        fd.set("mulai", mulai);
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
