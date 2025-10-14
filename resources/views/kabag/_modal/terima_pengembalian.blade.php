 <!-- Modal -->
 <div class="modal fade" id="terima_pengembalian{{ $item->id }}" tabindex="-1" role="dialog"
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
             <form action="{{ route('kabag.penerimaan', $item->id) }}"method="POST" enctype="multipart/form-data">
                 @csrf
                 <div class="modal-body">
                     <div class="row mt-12">
                        <div class="row mt-2">
                            <div class="form-group col-12">
                                <label for="nama_aset">Tanggal Hari Ini</label>
                                <input
                                type="date"
                                id="hariini"
                                name="tanggal_pengembalian"
                                class="form-control form-control-lg">
                            </div>
                            
                        </div>
                        <div class="row mt-2">
                            <div class="form-group col-12">
                                <label for="nama_aset">Keadaan Barang</label>
                                <input
                                type="text"
                                name="keadaan_barang"
                                class="form-control form-control-lg">
                            </div>
                            
                        </div>
                         <input type="text" name="status" class="form-control rounded"
                        autocomplete="off" value="Dikembalikan" hidden>
                        <input type="text" name="users_id" class="form-control rounded"
                        autocomplete="off" value="{{$item->user->id}}" hidden>
                        <input type="text" name="peminjaman_id" class="form-control rounded"
                        autocomplete="off" value="{{$item->id}}" hidden>
                 </div>
                 <div class="modal-footer">
                    <button type="button" class="btn btn-light-dark" data-bs-dismiss="modal">Tutup</button>
                     <button type="submit" class="btn btn-primary">Save</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
 <script type="text/javascript">
    window.onload = function () {/*from  w w  w.j a v a  2  s.  com*/
        //dd/mm/yyyy
        var hariini = new Date();
        console.log(date);
        var month = date.getMonth();
        console.log(month);
        var day = date.getDate();
        console.log(day);
        var year = hariini.getFullYear();
        console.log(year);
        console.log(month + "/" + day + "/" + year);
    }
    document
        .getElementById('hariini')
        .valueAsDate = new Date();
</script>
<script>
    document
        .getElementById('hariini')
        .readOnly = true;
</script>