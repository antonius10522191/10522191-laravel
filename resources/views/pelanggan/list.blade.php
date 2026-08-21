@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                Data Pelanggan
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola data pelanggan
            </p>
        </div>

        <a href="/pelanggan/create"
           class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            + Tambah Pelanggan
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-white/[0.03]">

        <form method="GET" class="mb-5 flex gap-3">

            <input
                type="text"
                name="q"
                class="w-full max-w-md rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                placeholder="Cari pelanggan..."
                value="{{ request('q') }}"
            >

            <button
                type="submit"
                class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-700">
                Cari
            </button>

        </form>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Nama Lengkap</th>
                        <th class="px-4 py-3">Jenis Kelamin</th>
                        <th class="px-4 py-3">Nomor HP</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                    @forelse($result as $item)

                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">

                            <td class="px-4 py-3">
                                {{ $item->id }}
                            </td>

                            <td class="px-4 py-3 font-medium text-gray-800 dark:text-white">
                                {{ $item->nama_lengkap }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->jenis_kelamin }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->nomor_hp }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->alamat_email }}
                            </td>

                            <td class="px-4 py-3">

                                <div class="flex gap-2">

                                    <a
                                        href="{{ route('pelanggan.edit', $item->id) }}"
                                        class="rounded-lg bg-yellow-500 px-3 py-2 text-xs font-medium text-white hover:bg-yellow-600">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('pelanggan.destroy', $item->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-red-600 px-3 py-2 text-xs font-medium text-white hover:bg-red-700"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                Data tidak ditemukan
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-5 text-sm text-gray-500">
            Menampilkan
            {{ $result->firstItem() ?? 0 }}
            sampai
            {{ $result->lastItem() ?? 0 }}
            dari
            {{ $result->total() }}
            data pelanggan
        </div>

        <div class="mt-4">
            {{ $result->links() }}
        </div>

    </div>

</div>

@endsection