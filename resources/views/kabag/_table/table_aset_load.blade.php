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
        @foreach ($_aset as $y)
        <tr>
            <td class="py-1" style=" text-align: center;">{{ $loop->iteration }}</td>
            <td> {{$y->nama_aset}}</td>
            <td> </td>
            <td> {{$y->status}} </td>
            <td>{{$y->jumlah_aset}}</td>
            <td>
                <button type="submit" class="btn btn-sm btn-dark btn-fw show_confirm" data-toggle="tooltip" title='Delete'>
                    <i class="fa-solid fa-trash fa-lg" style="color: #ff0000;"></i>
                </button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>