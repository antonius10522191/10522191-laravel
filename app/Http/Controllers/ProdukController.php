<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $result = Produk::with('kategori')->paginate(10);

        return view('produk.list', compact('result'));
    }

    public function create()
    {
        $kategori = Kategori::all();

        return view('produk.form', compact('kategori'));
    }

    public function edit(Produk $produk)
    {
        $kategori = Kategori::all();

        return view('produk.form', compact(
            'produk',
            'kategori'
        ));
    }

    public function store(Request $request, Produk $produk = null)
    {
        $request->validate([
            'kategori_id' => 'required',
            'nama_produk' => 'required',
            'stok' => 'required|numeric',
            'harga_produk' => 'required|numeric',
            'foto_produk' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = [
            'kategori_id' => $request->kategori_id,
            'nama_produk' => $request->nama_produk,
            'stok' => $request->stok,
            'harga_produk' => $request->harga_produk
        ];

        if ($request->hasFile('foto_produk')) {

            $fileName = time() . '.' .
                        $request->foto_produk->extension();

            $request->foto_produk
                    ->storeAs(
                        'produk',
                        $fileName,
                        'public'
                    );

            $data['foto_produk'] = $fileName;
        }

        Produk::updateOrCreate(
            [
                'id' => optional($produk)->id
            ],
            $data
        );

        return redirect('/produk')
            ->with(
                'success',
                'Produk berhasil disimpan'
            );
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect('/produk')
            ->with(
                'success',
                'Produk berhasil dihapus'
            );
    }
}