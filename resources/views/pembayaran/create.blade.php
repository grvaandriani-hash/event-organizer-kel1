<h2>Tambah Data Pembayaran</h2>

<form action="/pembayaran" method="POST">
    @csrf

    <p>Vendor:</p>
    <select name="vendor_id">
        @foreach ($vendor as $v)
            <option value="{{ $v->id }}">
                {{ $v->nama_vendor }}
            </option>
        @endforeach
    </select>

    <br><br>

    <p>Metode Bayar:</p>
    <select name="metode_bayar">
        <option value="Cash">Cash</option>
        <option value="Transfer">Transfer</option>
        <option value="QRIS">QRIS</option>
    </select>

    <br><br>

    <p>Total Bayar:</p>
    <input type="number" name="total_bayar">

    <br><br>

    <button type="submit">Simpan</button>
</form>