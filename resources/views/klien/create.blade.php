<h2>Tambah Data Klien</h2>

<form action="/klien" method="POST">
    @csrf

    <p>Nama:</p>
    <input type="text" name="nama_klien">

    <p>No HP:</p>
    <input type="text" name="no_hp">

    <p>Email:</p>
    <input type="text" name="email">

    <p>Alamat:</p>
    <textarea name="alamat"></textarea>

    <br><br>

    <button type="submit">Simpan</button>
</form>