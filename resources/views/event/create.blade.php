<h2>Tambah Data Event</h2>

<form action="/event" method="POST">
    @csrf

    <p>Klien:</p>
    <select name="klien_id">
        @foreach ($klien as $k)
            <option value="{{ $k->id }}">
                {{ $k->nama_klien }}
            </option>
        @endforeach
    </select>

    <br><br>

    <p>Jenis Event:</p>
    <select name="nama_event">
        <option value="Wedding">Wedding</option>
        <option value="Seminar">Seminar</option>
        <option value="Ulang Tahun">Ulang Tahun</option>
        <option value="Food Street">Food Street</option>
        <option value="Gathering">Gathering</option>
    </select>

    <br><br>

    <p>Tanggal Event:</p>
    <input type="date" name="tanggal_event">

    <br><br>

    <p>Lokasi:</p>
    <input type="text" name="lokasi">

    <br><br>

    <button type="submit">Simpan</button>
</form>