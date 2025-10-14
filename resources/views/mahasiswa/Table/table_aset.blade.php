<table id="style-1" class="table style-1 dt-table-hover">
    <thead>
        <tr>
            <th class="checkbox-column"> Record no. </th>
            <th>Nama Aset</th>
            <th>Jenis Lab</th>
            <th>Status</th>
            <th>Jumlah</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody id="table-aset">
        @foreach ($_aset as $item)
            @include('mahasiswa.modal.detail_aset')

            @include('mahasiswa.modal.tambah_keranjang')

            <tr>
                <td class="checkbox-column"> {{ $loop->iteration }} </td>
                <td>
                    <div class="d-flex gap-2">
                        <img alt="avatar" class="img-thumbnail" width="50"
                            src="{{ asset('uploads/Assets/' . $item->foto) }}">
                        <p class="align-self-center mb-0 user-name">
                            {{ $item->nama_aset }}
                        </p>
                    </div>
                </td>

                <td>
                    <p class="align-self-center mb-0 user-name">
                        {{ $item->laboratorium->nama_lab }}
                    </p>
                </td>
                <td><span
                        class="{{ $item->jumlah_aset === 0 ? 'text-danger' : 'text-primary' }}">{{ $item->status }}</span>
                </td>
                <td>{{ $item->jumlah_aset }}
                </td>
                <td>
                    <a class="badge badge-light-primary text-start me-2 action-edit" href="javascript:void(0);"
                        data-bs-toggle="modal" data-bs-target="#detail_aset{{ $item->id }}">
                        <i class="fa fa-eye"></i>
                    </a>
                    @if ($item->jumlah_aset > 0)
                        <a class="badge badge-light-success text-start me-2 action-edit" href="javascript:void(0);"
                            data-bs-toggle="modal" data-bs-target="#keranjang{{ $item->id }}">
                            <i class="fa fa-shopping-cart"></i>
                        </a>
                    @else
                        <a class="badge badge-light-danger text-start me-2 action-edit" href="javascript:void(0);"
                            onclick="soldout({{ $item->id }})"> <i class="fa fa-shopping-cart"></i>
                        </a>
                    @endif
                </td>
            </tr>
        @endforeach

    </tbody>
</table>
<script>
    function soldout(id) {
        swal({
            title: `Aset tidak tersedia`,
            text: "Jumlah aset yang tersedia tidak ada.",
            icon: "warning",
            buttons: false,
        })
    }
</script>

<script type="module">
    // var e;
    const c1 = $('#style-1').DataTable({
        headerCallback:function(e, a, t, n, s) {
            e.getElementsByTagName("th")[0].innerHTML=`
            <div class="form-check form-check-primary d-block">
                <input class="form-check-input chk-parent" type="checkbox" id="form-check-default">
            </div>`
        },
        columnDefs:[{
            targets:0, width:"30px", className:"", orderable:!1, render:function(e, a, t, n) {
                return `
                <div class="form-check form-check-primary d-block">
                    <input class="form-check-input child-chk" type="checkbox" id="form-check-default">
                </div>`
            }
        }],
        "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
    "<'table-responsive'tr>" +
    "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
        "oLanguage": {
            "oPaginate": { "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>', "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>' },
            "sInfo": "Showing page _PAGE_ of _PAGES_",
            "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
            "sSearchPlaceholder": "Search...",
           "sLengthMenu": "Results :  _MENU_",
        },
        "lengthMenu": [5, 10, 20, 50],
        "pageLength": 10
    });

    multiCheck(c1);

</script>
