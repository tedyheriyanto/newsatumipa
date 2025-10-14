<!-- Modal -->
<div class="modal fade modal-xl" id="detail_pengajuan{{ $item->id }}" tabindex="-1" role="dialog"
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
                    <div class="col-lg-3">
                        <div>
                            <h6 class="fw-bold">Jurusan</h6>
                            <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->nama_jurusan }}
                            </h6>
                        </div>
                        <div>
                            <h6 class="fw-bold">NIM</h6>
                            <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->nim_nip }}
                            </h6>
                        </div>
                        <div>
                            <h6 class="fw-bold">Email</h6>
                            <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->email }}
                            </h6>
                        </div>
                        <div>
                            <h6 class="fw-bold">Laboratorium</h6>
                            <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->aset->laboratorium->nama_lab }}
                            </h6>
                        </div>
                        <div class="mt-4">
                            <h6 class="fw-bold">Kategori</h6>
                            <h6 class="fw-semibold" style="margin-left: 10px">
                                <h6 class="fw-semibold" style="margin-left: 10px"></h6>
                                <h6 class="fw-semibold" style="margin-left: 10px">{{
                                    $item->aset->kategori->nama_kategori }}</h6>
                            </h6>
                        </div>

                        <div class="mt-4">
                            <h6 class="fw-bold">Status</h6>
                            <h6 class="fw-semibold {{ $item->status === 'Tertunda' ? 'text-warning' : ($item->status === 'Terverifikasi' ? 'text-info' : ($item->status === 'Selesai' ? 'text-dark' : '')) }}"
                                style="margin-left: 10px">{{ $item->status === 'Tertunda' ? 'Menunggu Persetujuan' : (
                                $item->status === 'Terverifikasi' ? 'Peminjaman Aset Disetujui' : '') }}</h6>
                        </div>
                        <div class="mt-4">
                            <h6 class="fw-bold">Keterangan Keperluan</h6>
                            <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->keterangan_keperluan }}</h6>
                        </div>

                    </div>
                    <div class="col-lg-3">
                        <div>
                            <h6 class="fw-bold">Nama Aset</h6>
                            <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->nama_aset }}</h6>
                        </div>
                        <div class="mt-4">
                            <h6 class="fw-bold">Jumlah Aset Yg Dipinjam</h6>
                            <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->jumlah }}</h6>
                        </div>
                        <div class="mt-4">
                            <h6 class="fw-bold">Deskripsi Aset</h6>
                            <h6 class="fw-semibold" style="margin-left: 10px">{{ $item->deskripsi }}</h6>
                        </div>


                        <div class="mt-4">
                            <h6 class="fw-bold">Tanggal Peminjaman</h6>
                            <h6 class="fw-semibold text-success" style="margin-left: 10px">{{
                                \Carbon\Carbon::parse($item->tanggal_pinjam)->translatedFormat('d
                                F Y')
                                }}</h6>
                        </div>
                        <div class="mt-4">
                            <h6 class="fw-bold">Tanggal Pengembalian</h6>
                            <h6 class="fw-semibold text-success" style="margin-left: 10px">{{
                                \Carbon\Carbon::parse($item->tanggal_harus_kembali)->translatedFormat('d
                                F Y')
                                }}</h6>
                        </div>

                    </div>
                    <div class="col-lg-6">
                        <div class="simple-pill">

                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active shadow-none fs-6" style="color: rgb(0, 80, 155)"
                                        id="pills-home-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-home{{ $item->id }}" type="button" role="tab"
                                        aria-controls="pills-home" aria-selected="true">Foto
                                        Aset</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link shadow-none fs-6" style="color: rgb(0, 80, 155)"
                                        id="pills-profile-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-profile{{ $item->id }}" type="button" role="tab"
                                        aria-controls="pills-profile" aria-selected="false">Surat Keterangan</button>
                                </li>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-home{{ $item->id }}" role="tabpanel"
                                    aria-labelledby="pills-home-tab" tabindex="0">
                                    <div>
                                        <h6 class="fw-bold">Foto Aset</h6>
                                        <img src="{{ asset('uploads/Assets/' . $item->foto) }}" id="foto-view"
                                            class="img-thumbnail" alt="">
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-profile{{ $item->id }}" role="tabpanel"
                                    aria-labelledby="pills-profile-tab" tabindex="0">
                                    <div>
                                        <h6 class="fw-bold">Surat Keterangan</h6>
                                        <object
                                            data="{{ asset('uploads/Surat_Keterangan/' . $item->surat_keterangan) }}"
                                            type="application/pdf" width="100%" height="500px">
                                            <p>
                                                Browser Anda tidak mendukung file PDF.
                                                <a href="{{ asset('uploads/Surat_Keterangan/' . $item->surat_keterangan) }}"
                                                    class="small" target="__blank">Download filenya sekarang</a>
                                            </p>
                                        </object>
                                    </div>
                                </div>
                            </div>

                        </div>


                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button class="btn btn-light-dark" data-bs-dismiss="modal">Tutup</button>
                {{-- <button type="submit" class="btn btn-success">Masukkan ke keranjang</button> --}}
            </div>
        </div>
    </div>
</div>
