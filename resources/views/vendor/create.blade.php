<h2>Tambah Data Vendor</h2>

<form action="/vendor" method="POST">
    @csrf

    <p>Nama Vendor:</p>
    <select name="nama_vendor">
        <option value="Catering">Catering</option>
        <option value="Dekorasi">Dekorasi</option>
        <option value="Sound System">Sound System</option>
        <option value="Fotografer">Fotografer</option>
        <option value="MC">MC</option>
    </select>

    <br><br>

    <p>Harga:</p>
    <input type="number" name="harga">

    <br><br>

    <button type="submit">Simpan</button>
</form>