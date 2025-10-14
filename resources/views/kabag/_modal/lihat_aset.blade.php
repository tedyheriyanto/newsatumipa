 <!-- Modal -->

 <div class="modal fade" id="lihat_aset{{ $item->id }}" tabindex="-1" role="dialog"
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
             <div id="ct" class="note-container note-grid">

                 <div class="note-item all-notes note-social">
                     <div class="note-inner-content">
                         <div class="note-content">
                             <p class="note-title">
                                 <img alt="avatar" class="img-thumbnail"
                                     style="  display: block; margin-left: auto;margin-right: auto;" width="400"
                                     src="{{ asset('uploads/Assets/' . $item->foto) }}">
                             </p>
                             <div class="note-description-content">
                                 <p class="note-description" style="text-align: center"> Nama Aset:
                                     {{ $item->nama_aset }}</p>
                                 <p class="meta-time" style="text-align: center">Jumlah aset: {{ $item->jumlah_aset }}
                                 </p>
                                 <p class="note-title" style="text-align: center">
                                     Deskripsi Aset: {{ $item->deskripsi }}
                                 </p>
                             </div>
                         </div>

                     </div>
                 </div>



             </div>

         </div>
     </div>
 </div>
