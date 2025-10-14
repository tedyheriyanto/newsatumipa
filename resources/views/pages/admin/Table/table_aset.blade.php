<table id="style-1" class="table style-1 dt-table-hover">
    <thead>
        <tr>
            <th class="checkbox-column"> Record no. </th>
            <th>Nama Mata Kuliah</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Hari</th>
            <th>Ruangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($events as $item)
              @include('admin.modal.edit-jadwal')
            <tr>
                <td class="checkbox-column"> {{ $loop->iteration }} </td>


                <td>
                    <p class="align-self-center mb-0 user-name">
                        {{ $item->nama_makul }}
                    </p>
                </td>
           
                <td>{{ $item->jam_mulai }}
                </td>
                <td>{{ $item->jam_selesai }}
                </td>
                <td>
                    @if($item->hari == 0)
                        Senin
                    @elseif($item->hari == 1)
                        Selasa
                    @elseif($item->hari == 2)
                        Rabu
                    @elseif($item->hari == 3)
                        Kamis
                    @elseif($item->hari == 4)
                        Jumat
                    @elseif($item->hari == 5)
                        Sabtu
                    @elseif($item->hari == 6)
                        Minggu
                    @endif
                </td>
                <td>    {{ $item->ruangan->nama_ruangan }}</td>
                <td>
                    <a class="badge badge-light-primary text-start me-2 action-edit" href="javascript:void(0);"
                        data-bs-toggle="modal" data-bs-target="#edit-jadwal{{ $item->id }}"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="feather feather-edit-3">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z">
                            </path>
                        </svg></a>

                    <form class="badge badge-light-danger text-start" id="form-delete"
                    method="POST"action="javascript:void(0)">
                    @csrf
                    <a class="badge-light-danger" href="javascript:void(0);"
                        onclick="deleteJadwal({{ $item->id }})"><svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-trash">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path
                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                            </path>
                        </svg></a>
                </form>
                </td>

            </tr>
        @endforeach

    </tbody>
</table>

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

