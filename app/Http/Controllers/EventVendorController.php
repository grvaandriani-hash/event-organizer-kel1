<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Vendor;
use App\Models\EventVendor;
use Illuminate\Http\Request;

class EventVendorController extends Controller
{
    public function index()
    {
        $data = EventVendor::all();

        return view('vendorevent.index', compact('data'));
    }

    public function create()
    {
        $event = Event::all();
        $vendor = Vendor::all();

        return view('vendorevent.create', compact('event', 'vendor'));
    }

    public function store(Request $request)
    {
        EventVendor::create([
            'event_id' => $request->event_id,
            'vendor_id' => $request->vendor_id,
        ]);

        return redirect('/pembayaran/create');
    }
}