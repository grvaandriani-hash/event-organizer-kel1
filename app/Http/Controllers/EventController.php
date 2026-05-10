<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Klien;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $data = Event::with('klien')->get();

        return view('event.index', compact('data'));
    }

    public function create()
    {
        $klien = Klien::all();

        return view('event.create', compact('klien'));
    }

    public function store(Request $request)
    {
        Event::create([
            'klien_id' => $request->klien_id,
            'nama_event' => $request->nama_event,
            'tanggal_event' => $request->tanggal_event,
            'lokasi' => $request->lokasi,
        ]);

        return redirect('/vendor/create');
    }

    public function show(Event $event)
    {
        //
    }

    public function edit(Event $event)
    {
        $klien = Klien::all();

        return view('event.edit', compact('event', 'klien'));
    }

    public function update(Request $request, Event $event)
    {
        $event->update([
            'klien_id' => $request->klien_id,
            'nama_event' => $request->nama_event,
            'tanggal_event' => $request->tanggal_event,
            'lokasi' => $request->lokasi,
        ]);

        return redirect('/event');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect('/event');
    }
}