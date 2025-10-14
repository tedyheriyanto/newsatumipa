 <!-- Modal -->
 <div class="modal fade" id="tambah_aset" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalCenterTitle">Tambah Aset</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                     <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                         <line x1="18" y1="6" x2="6" y2="18"></line>
                         <line x1="6" y1="6" x2="18" y2="18"></line>
                     </svg>
                 </button>
             </div>
             <form action="{{ route('aset.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                 <div class="modal-body">
                     <div class="row">

                         <div class="form-group col-6">
                             <label for="laboratorium_id">laboratorium</label>
                             <select class="form-select-lg form-select" name="laboratorium_id" id="laboratorium_id">
                                 <option value="">-- Pilih --</option>
                                 @foreach ($_lab as $lab)
                                     <option value="{{ $lab->id }}">{{ $lab->nama_lab }}</option>
                                 @endforeach
                             </select>
                         </div>
                         <div class="form-group col-6">
                             <label for="kategori_id">Kategori</label>
                             <select class="form-select-lg form-select" name="kategori_id" id="kategori_id">
                                 <option value="">-- Pilih --</option>
                                 @foreach ($_kategori as $kategori)
                                     <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                                 @endforeach
                             </select>
                         </div>
                     </div>
                     <div class="row mt-2">
                         <div class="form-group col-8">
                             <label for="nama_aset">Nama Aset</label>
                             <input type="text" name="nama_aset" class="form-control form-control-lg"
                                 placeholder="e.g. Bangkai Tikus" required>
                         </div>
                         <div class="form-group col-4">
                             <label for="jumlah_aset">Jumlah Aset</label>
                             <input type="number" name="jumlah_aset" class="form-control form-control-lg"
                                 placeholder="e.g. 12" required>
                         </div>

                     </div>
                     <div class="form-group mt-2">
                         <label for="deskripsi">Deskripsi</label>
                         <textarea class="form-control" name="deskripsi" id="deskripsi" cols="30" rows="10"
                             placeholder="e.g. Tulis detail penggunaan" required></textarea>
                     </div>
                     <div class="form-group mt-2">
                         <label for="foto">Foto Aset</label>
                         <input type="file" name="foto" id="foto" class="form-control form-control-lg" required>
                     </div>
                 </div>
                 <div class="modal-footer">
                     <button class="btn btn-light-dark" data-bs-dismiss="modal">Discard</button>
                     <button type="submit" class="btn btn-primary">Save</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
