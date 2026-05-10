<h2>Edit Data Event</h2>

<form action="/event/{{ $event->id }}" method="POST">
    @csrf
    @method('PUT')

    <p>Klien:</p>
    <select name="klien_id">
        @foreach($klien as $item)
            <option value="{{ $item->id }}"
                {{ $event->klien_id == $item->id ? 'selected' : '' }}>
                {{ $item->nama_klien }}
            </option>
        @endforeach
    </select>

    <p>Nama Event:</p>
    <input type="text"
           name="nama_event"
           value="{{ $event->nama_event }}">

    <p>Tanggal Event:</p>
    <input type="date"
           name="tanggal_event"
           value="{{ $event->tanggal_event }}">

    <p>Lokasi:</p>
    <input type="text"
           name="lokasi"
           value="{{ $event->lokasi }}">

    <p>Status:</p>
    <input type="text"
           name="status"
           value="{{ $event->status }}">

    <br><br>

    <button type="submit">Update</button>
</form>