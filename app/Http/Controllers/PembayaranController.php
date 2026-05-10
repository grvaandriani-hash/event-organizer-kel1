<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $data = Pembayaran::all();

        return view('pembayaran.index', compact('data'));
    }

    public function create()
    {
        $vendor = Vendor::all();

        return view('pembayaran.create', compact('vendor'));
    }

    public function store(Request $request)
    {
        Pembayaran::create([
            'vendor_id' => $request->vendor_id,
            'metode_bayar' => $request->metode_bayar,
            'total_bayar' => $request->total_bayar,
        ]);

        return redirect('/pembayaran');
    }
}