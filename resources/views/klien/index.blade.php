<table border="1">
    <h1>Data Klien</h1>

    <a href="/klien/create">Tambah Data</a>
    <br><br>

    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>No HP</th>
        <th>Email</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>

    @foreach ($data as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->no_hp }}</td>
        <td>{{ $item->email }}</td>
        <td>{{ $item->alamat }}</td>

        <td>
            <a href="/klien/{{ $item->id }}/edit">Edit</a>

            <form action="/klien/{{ $item->id }}" method="POST" style="display:inline;">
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