<h2>Pilih Vendor untuk Event</h2>

<form action="/event-vendor" method="POST">
    @csrf

    <p>Event:</p>
    <select name="event_id">
        @foreach ($event as $e)
            <option value="{{ $e->id }}">
                {{ $e->nama_event }}
            </option>
        @endforeach
    </select>

    <br><br>

    <p>Vendor:</p>
    <select name="vendor_id">
        @foreach ($vendor as $v)
            <option value="{{ $v->id }}">
                {{ $v->nama_vendor }}
            </option>
        @endforeach
    </select>

    <br><br>

    <button type="submit">Simpan</button>
</form>