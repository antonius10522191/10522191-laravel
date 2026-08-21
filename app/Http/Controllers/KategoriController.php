<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $result = Kategori::paginate(10);

        return view('kategori.list', compact('result'));
    }

    public function create()
    {
        return view('kategori.form');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.form', compact('kategori'));
    }

    public function store(Request $request, Kategori $kategori = null)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        Kategori::updateOrCreate(
            ['id' => optional($kategori)->id],
            [
                'nama_kategori' => $request->nama_kategori
            ]
        );

        return redirect('/kategori');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return redirect('/kategori');
    }
}