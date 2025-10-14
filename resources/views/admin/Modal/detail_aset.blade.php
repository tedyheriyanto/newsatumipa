 <!-- Modal -->
 <div class="modal fade" id="detail_aset{{ $item->id }}" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalCenterTitle">Detail Aset</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                     <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                         <line x1="18" y1="6" x2="6" y2="18"></line>
                         <line x1="6" y1="6" x2="18" y2="18"></line>
                     </svg>
                 </button>
             </div>
             <form action="{{ route('aset.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                 @csrf
                 <div class="modal-body">
                     <div class="row">

                         <div class="form-group col-5">
                             <label for="laboratorium_id">laboratorium</label>
                             <select class="form-select-lg form-select" name="laboratorium_id" id="laboratorium_id">
                                 @foreach ($_lab as $lab)
                                     <option {{ $lab->id === $item->laboratorium_id ? 'selected' : '' }} value="{{ $lab->id }}">
                                         {{ $lab->nama_lab }}</option>
                                 @endforeach
                             </select>
                         </div>
                         <div class="form-group col-7">
                             <label for="kategori_id">Prodi</label>
                             <select class="form-select-lg form-select" name="kategori_id" id="kategori_id">
                                 @foreach ($_kategori as $kategori)
                                     <option {{ $kategori->id === $item->kategori_id ? 'selected' : '' }}
                                         value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                                 @endforeach
                             </select>
                         </div>
                     </div>
                     <div class="row mt-2">
                         <div class="form-group col-8">
                             <label for="nama_aset">Nama Aset</label>
                             <input type="text" name="nama_aset" class="form-control form-control-lg"
                                 placeholder="e.g. Bangkai Tikus" value="{{ $item->nama_aset }}">
                         </div>
                         <div class="form-group col-4">
                             <label for="jumlah_aset">Jumlah Aset</label>
                             <input type="number" name="jumlah_aset" class="form-control form-control-lg"
                                 placeholder="e.g. 12" value="{{ $item->jumlah_aset }}">
                         </div>

                     </div>
                     <div class="form-group mt-2">
                         <label for="deskripsi">Deskripsi</label>
                         <textarea class="form-control" name="deskripsi" id="deskripsi" cols="30" rows="10"
                             placeholder="e.g. Tulis detail penggunaan">{{ $item->deskripsi }}</textarea>
                     </div>
                     <div class="form-group mt-2">
                         <ul class="nav nav-pills mb-3 flex justify-content-center" id="pills-tab" role="tablist">
                             <li class="nav-item shadow-none" role="presentation">
                                 <button class="nav-link active shadow-none" id="pills-home-tab" data-bs-toggle="pill"
                                     data-bs-target="#pills-home{{ $item->id }}" type="button" role="tab"
                                     aria-controls="pills-home" aria-selected="true">Foto Aset</button>
                             </li>
                             <li class="nav-item shadow-none" role="presentation">
                                 <button class="nav-link shadow-none" id="pills-profile-tab" data-bs-toggle="pill"
                                     data-bs-target="#pills-profile{{ $item->id }}" type="button" role="tab"
                                     aria-controls="pills-profile" aria-selected="false">Edit Foto</button>
                             </li>
                         </ul>
                         <div class="tab-content" id="pills-tabContent">
                             <div class="tab-pane fade show active" id="pills-home{{ $item->id }}"
                                 role="tabpanel" aria-labelledby="pills-home-tab">
                                 <img src="{{ asset('uploads/Assets/' . $item->foto) }}" id="foto-view"
                                     class="img-thumbnail" alt="">
                             </div>
                             <div class="tab-pane fade" id="pills-profile{{ $item->id }}" role="tabpanel"
                                 aria-labelledby="pills-profile-tab">
                                 <label for="foto">Foto Aset</label>

                                 <input type="file" name="foto" id="foto"
                                     class="form-control form-control-lg">
                             </div>
                         </div>
                     </div>

                 </div>
                 <div class="modal-footer">
                     <button class="btn btn-light-dark" data-bs-dismiss="modal">Tutup</button>
                     <button type="submit" class="btn btn-primary">Simpan</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
