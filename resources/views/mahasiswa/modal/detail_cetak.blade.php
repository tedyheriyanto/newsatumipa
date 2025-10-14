 <!-- Modal -->
 <div class="modal fade zoomInUp modal-xl " id="detail_cetak" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered " role="document">
         <div class="modal-content">

             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalCenterTitle">Cetak Bukti Peminjaman</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                     <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                         <line x1="18" y1="6" x2="6" y2="18"></line>
                         <line x1="6" y1="6" x2="18" y2="18"></line>
                     </svg>
                 </button>
             </div>

             <div class="modal-body fs-3 overflow-scroll">
                 @foreach ($_get_lab_temp as $_lab)
                     <p class="fw-bolder" style="color: rgb(5, 79, 139)">{{ $_lab->nama_lab }}</p>
                     <table class="table table-hover" style="white-space: nowrap; overflow-x: hidden">
                         <thead style=" text-align: start;">
                             <tr>
                                 <th>No</th>
                                 <th>Nama Aset</th>
                                 <th>Jumlah</th>
                                 <th>Status</th>
                                 <th>Tanggal Peminjaman</th>
                                 <th>Tanggal Pengembalian</th>
                             </tr>
                         </thead>
                         <tbody style=" text-align: start;">
                             <?php $i = 0; ?>
                             @foreach ($_detail_cart as $_cart)
                                 @if ($_cart->aset->laboratorium_id === $_lab->id)
                                     <?php $i += 1; ?>
                                     <tr>
                                         <td>{{ $i }}</td>
                                         <td>{{ $_cart->aset->nama_aset }}</td>
                                         <td>
                                             {{ $_cart->jumlah }}
                                         </td>
                                         {{-- @if ($_cart->status === 'Tertunda') text-info @endif --}}
                                         <td>
                                             <p
                                                 class="{{ $_cart->status === 'Tertunda' ? 'text-info' : ($_cart->status === 'Diproses' ? 'text-success' : ($_cart->status === 'Selesai' ? 'text-dark' : '')) }}">
                                                 {{ $_cart->status === 'Tertunda' ? 'Menunggu Verifikasi' : $_cart->status }}
                                             </p>
                                         </td>
                                         <td>{{ $_cart->tanggal_pinjam }}</td>
                                         <td>{{ $_cart->tanggal_harus_kembali }}</td>
                                     </tr>
                                 @endif
                             @endforeach
                         </tbody>
                     </table>
                 @endforeach
             </div>
             <div class="modal-footer">
                 <a href="{{ route('peminjaman.print') }}" class="px-4 py-2 bg-info text-white fa-pull-right">
                     <i class="fa fa-print"></i>
                     Cetak Sekarang
                 </a>
                 {{-- <button type="submit" class="btn btn-success">Masukkan ke keranjang</button> --}}
             </div>
         </div>
     </div>
 </div>
