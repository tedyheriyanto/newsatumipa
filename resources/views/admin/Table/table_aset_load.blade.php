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
    <tbody id="table-aset">
        <tr>
            @for ($i = 0; $i < 7; $i++)
                <td>
                    <div class="text-center">
                        <div class="spinner-grow text-warning align-self-center"></div>
                    </div>        
                </td>
            @endfor
        </tr>
    </tbody>
</table>
