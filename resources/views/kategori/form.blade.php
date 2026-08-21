@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            {{ isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori' }}
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Kelola data kategori produk
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
            <strong>Perhatian:</strong>

            <ul class="mt-2 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-2xl rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-white/[0.03]">

        <form method="POST"
              action="{{ isset($kategori) ? '/kategori/create/'.$kategori->id : '/kategori/create' }}">

            @csrf

            <div class="mb-6">

                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-white">
                    Nama Kategori
                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    value="{{ old('nama_kategori', @$kategori->nama_kategori) }}"
                    placeholder="Masukkan nama kategori"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                >

            </div>

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                    Simpan
                </button>

                <a
                    href="/kategori"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-white">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection