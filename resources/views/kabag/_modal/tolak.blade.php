 <!-- Modal -->
 <div class="modal fade" id="tolak{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalCenterTitle">Menolak Peminjaman</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                     <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                         <line x1="18" y1="6" x2="6" y2="18"></line>
                         <line x1="6" y1="6" x2="18" y2="18"></line>
                     </svg>
                 </button>
             </div>

             <form action="{{ route('kabag.peminjaman.tolak', $item->id) }}"method="POST" enctype="multipart/form-data">

                 @csrf
                 <div class="modal-body">
                     <div class="row mt-8">
                         <div class="form-group col-12">
                             <label for="nama_aset">Alasan Menolak</label>
                             <textarea
                             id="w3review"
                             class="form-control rounded "
                             name="message"
                             rows="10"
                             cols="100">

(Tolong diisi alasan menolak peminjaman aset ini)</textarea>

                         </div>
                         <input type="text" name="status" class="form-control rounded"
                                                        autocomplete="off" value="Ditolak" hidden="hidden">
                 </div>
                 <div class="modal-footer">
                    <button type="button" class="btn btn-light-dark" data-bs-dismiss="modal">Tutup</button>
                     <button type="submit" class="btn btn-primary">Save</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
