<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
   public function index(Request $request)
{
    $q = $request->q;

    $query = Pelanggan::query();

    if (!empty($q)) {

        $query->where('nama_lengkap', 'like', $q.'%');

    }

    $result = $query->paginate(15);

    return view('pelanggan.list', compact('result', 'q'));
}
    public function create()
    {
        return view('pelanggan.form');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.form', compact('pelanggan'));
    }

    public function store(Request $request, Pelanggan $pelanggan = null)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required',
            'nomor_hp' => 'required',
            'alamat_email' => 'required|email'
        ]);

        Pelanggan::updateOrCreate(
            ['id' => optional($pelanggan)->id],
            [
                'nama_lengkap' => $request->nama_lengkap,
                'jenis_kelamin' => $request->jenis_kelamin,
                'nomor_hp' => $request->nomor_hp,
                'alamat_email' => $request->alamat_email
            ]
        );

        return redirect('/pelanggan')
            ->with('success', 'Data berhasil disimpan');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return redirect('/pelanggan')
            ->with('success', 'Data berhasil dihapus');
    }
}