<h2>Data Event Vendor</h2>

<table border="1">
    <tr>
        <th>No</th>
        <th>Event</th>
        <th>Vendor</th>
    </tr>

    @foreach ($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->event->nama_event }}</td>
        <td>{{ $d->vendor->nama_vendor }}</td>
    </tr>
    @endforeach

</table>