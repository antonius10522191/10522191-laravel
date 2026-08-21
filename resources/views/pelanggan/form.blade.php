@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
            {{ isset($pelanggan) ? 'Edit Pelanggan' : 'Tambah Pelanggan' }}
        </h1>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 p-4 text-red-700">
            <strong>Perhatian</strong>

            <ul class="mt-2 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">

        <form method="POST"
              action="{{ isset($pelanggan) ? '/pelanggan/create/'.$pelanggan->id : '/pelanggan/create' }}">

            @csrf

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-white">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="nama_lengkap"
                    value="{{ old('nama_lengkap', @$pelanggan->nama_lengkap) }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                >
            </div>

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-white">
                    Jenis Kelamin
                </label>

                <select
                    name="jenis_kelamin"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                >
                    <option value="">Pilih Jenis Kelamin</option>

                    <option value="L"
                        {{ old('jenis_kelamin', @$pelanggan->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                        Laki-Laki
                    </option>

                    <option value="P"
                        {{ old('jenis_kelamin', @$pelanggan->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
            </div>

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-white">
                    Nomor HP
                </label>

                <input
                    type="text"
                    name="nomor_hp"
                    value="{{ old('nomor_hp', @$pelanggan->nomor_hp) }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                >
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-white">
                    Alamat Email
                </label>

                <input
                    type="email"
                    name="alamat_email"
                    value="{{ old('alamat_email', @$pelanggan->alamat_email) }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                >
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700"
                >
                    Simpan
                </button>

                <a
                    href="/pelanggan"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-white"
                >
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>

@endsection