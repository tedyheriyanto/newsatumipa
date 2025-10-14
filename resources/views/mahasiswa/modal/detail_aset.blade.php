
<!-- Modal -->
<div class="modal fade modal-lg" id="detail_aset{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Detail Aset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="feather feather-x">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="modal-body fs-3">
                <div class="row">
                    <div class="col-6">
                        <h6 class="fw-bold">Laboratorium</h6>
                        <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->laboratorium->nama_lab }}</h6>
                    </div>
                    <div class="col-6">
                        <h6 class="fw-bold">Kategori</h6>
                        <h6 class="fw-semibold" style="margin-left: 10px">
                            <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->kategori->keterangan }}</h6>
                            {{-- {{ $_kategori->where('id', $item->kategori_id)->first()->nama_kategori }} --}}
                        </h6>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <h6 class="fw-bold">Nama Aset</h6>
                        <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->nama_aset }}</h6>
                    </div>
                    <div class="col-6">
                        <h6 class="fw-bold">Jumlah Aset</h6>
                        <h6 class="fw-semibold {{ $item->jumlah_aset === 0 ? 'text-danger' : 'text-success' }}"
                            style="margin-left: 10px">{{ $item->jumlah_aset }}</h6>
                    </div>
                </div>
                <div>
                    <h6 class="fw-bold">Status</h6>
                    <h6 class="fw-semibold {{ $item->jumlah_aset === 0 ? 'text-danger' : 'text-success' }}"
                        style="margin-left: 10px">{{ $item->status }}</h6>
                </div>
                <div>
                    <h6 class="fw-bold">Deskripsi</h6>
                    <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->deskripsi }}</h6>
                </div>
                <div>
                    <h6 class="fw-bold">Foto Aset</h6>
                    <img src="{{ asset('uploads/Assets/' . $item->foto) }}" id="foto-view" class="img-thumbnail" alt="">
                </div>

            </div>
            <div class="modal-footer">
                <button class="btn btn-light-dark" data-bs-dismiss="modal">Tutup</button>
                {{-- <button type="submit" class="btn btn-success">Masukkan ke keranjang</button> --}}
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>

