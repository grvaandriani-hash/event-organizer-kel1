<h2>Data Event</h2>

<a href="/event/create">Tambah Data</a>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Klien</th>
        <th>Nama Event</th>
        <th>Tanggal</th>
        <th>Lokasi</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->klien->nama_klien }}</td>
        <td>{{ $item->nama_event }}</td>
        <td>{{ $item->tanggal_event }}</td>
        <td>{{ $item->lokasi }}</td>
        <td>{{ $item->status }}</td>

        <td>
            <a href="/event/{{ $item->id }}/edit">Edit</a>

            <form action="/event/{{ $item->id }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach

</table>