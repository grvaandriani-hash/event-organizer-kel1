<h2>Data Vendor</h2>

<a href="/vendor/create">Tambah Data</a>

<table border="1">
    <tr>
        <th>No</th>
        <th>Nama Vendor</th>
        <th>Harga</th>
    </tr>

    @foreach ($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nama_vendor }}</td>
        <td>{{ $d->harga }}</td>
    </tr>
    @endforeach

</table>