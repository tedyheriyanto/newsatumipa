<!-- Modal -->
<div class="modal fade modal-xl" id="syarat{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">{{ $item->name }}</h5>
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
                    <div class="col-lg-12">
                                    <div>
                                        <h6 class="fw-bold">Surat Keterangan</h6>
                                        <object data="{{ asset('uploads/Surat_Keterangan/' . $item->surat_keterangan) }}" type="application/pdf" width="100%"
                                            height="500px">
                                            <p>
                                                Browser Anda tidak mendukung file PDF.
                                                <a href="{{ asset('uploads/Surat_Keterangan/' . $item->surat_keterangan) }}" class="small"
                                                    target="__blank">Download filenya sekarang</a>
                                            </p>
                                        </object>
                                    </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button class="btn btn-dark" data-bs-dismiss="modal">Tutup</button>
                {{-- <button type="submit" class="btn btn-success">Masukkan ke keranjang</button> --}}
            </div>
        </div>
    </div>
</div>
