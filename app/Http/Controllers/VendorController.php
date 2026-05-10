<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $data = Vendor::all();

        return view('vendor.index', compact('data'));
    }

    public function create()
    {
        return view('vendor.create');
    }

    public function store(Request $request)
    {
        Vendor::create([
            'nama_vendor' => $request->nama_vendor,
            'jenis_vendor' => $request->jenis_vendor,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect('/event-vendor/create');
    }

    public function edit($id)
    {
        $data = Vendor::findOrFail($id);

        return view('vendor.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Vendor::findOrFail($id);

        $data->update([
            'nama_vendor' => $request->nama_vendor,
            'jenis_vendor' => $request->jenis_vendor,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect('/vendor');
    }

    public function destroy($id)
    {
        $data = Vendor::findOrFail($id);
        $data->delete();

        return redirect('/vendor');
    }
}