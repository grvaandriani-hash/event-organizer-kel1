<h2>Data Pembayaran</h2>

<table border="1">
    <tr>
        <th>No</th>
        <th>Vendor</th>
        <th>Metode Bayar</th>
        <th>Total Bayar</th>
    </tr>

    @foreach ($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->vendor->nama_vendor }}</td>
        <td>{{ $d->metode_bayar }}</td>
        <td>{{ $d->total_bayar }}</td>
    </tr>
    @endforeach

</table>