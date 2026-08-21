@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            {{ isset($produk) ? 'Edit Produk' : 'Tambah Produk' }}
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Kelola data produk
        </p>
    </div>

    @if ($errors->any())

        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">

            <strong>Perhatian</strong>

            <ul class="mt-2 list-disc pl-5">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    <div class="max-w-3xl rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-white/[0.03]">

        <form
            action="{{ isset($produk) ? '/produk/create/'.$produk->id : '/produk/create' }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf


            {{-- Kategori --}}

            <div class="mb-5">

                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-white">
                    Kategori Produk
                </label>

                <select
                    name="kategori_id"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white">

                    <option value="">
                        Pilih Kategori
                    </option>

                    @foreach($kategori as $item)

                        <option
                            value="{{ $item->id }}"
                            {{ old('kategori_id', @$produk->kategori_id) == $item->id ? 'selected' : '' }}>

                            {{ $item->nama_kategori }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Nama Produk --}}

            <div class="mb-5">

                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-white">
                    Nama Produk
                </label>

                <input
                    type="text"
                    name="nama_produk"
                    value="{{ old('nama_produk', @$produk->nama_produk) }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white">

            </div>


            {{-- Stok --}}

            <div class="mb-5">

                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-white">
                    Stok
                </label>

                <input
                    type="number"
                    name="stok"
                    value="{{ old('stok', @$produk->stok) }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white">

            </div>


            {{-- Harga --}}

            <div class="mb-5">

                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-white">
                    Harga Produk
                </label>

                <input
                    type="number"
                    name="harga_produk"
                    value="{{ old('harga_produk', @$produk->harga_produk) }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white">

            </div>


            {{-- Foto Produk --}}

            <div class="mb-6">

                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-white">
                    Foto Produk
                </label>

                <input
                    type="file"
                    name="foto_produk"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">

                @if(isset($produk) && $produk->foto_produk)

                    <div class="mt-4">

                        <p class="mb-2 text-sm text-gray-500">
                            Foto saat ini:
                        </p>

                        <img
                            src="{{ asset('storage/produk/'.$produk->foto_produk) }}"
                            class="max-h-40 rounded-lg border border-gray-200 p-1"
                            alt="Foto Produk">

                    </div>

                @endif

            </div>


            {{-- Tombol --}}

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">

                    {{ isset($produk) ? 'Update Produk' : 'Simpan Produk' }}

                </button>

                <a
                    href="/produk"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-white">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection