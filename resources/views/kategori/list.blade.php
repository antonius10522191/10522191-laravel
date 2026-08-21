@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6">

    <div class="mb-6 flex items-center justify-between">

        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                Data Kategori
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Kelola data kategori produk
            </p>
        </div>

        <a href="/kategori/create"
           class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            + Tambah Kategori
        </a>

    </div>


    @if(session('success'))

        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>

    @endif


    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-white/[0.03]">

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">

                    <tr>

                        <th class="px-4 py-3">
                            ID
                        </th>

                        <th class="px-4 py-3">
                            Nama Kategori
                        </th>

                        <th class="px-4 py-3">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                    @forelse($result as $item)

                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">

                        <td class="px-4 py-3">
                            {{ $item->id }}
                        </td>

                        <td class="px-4 py-3 font-medium text-gray-800 dark:text-white">
                            {{ $item->nama_kategori }}
                        </td>

                        <td class="px-4 py-3">

                            <div class="flex gap-2">

                                <a
                                    href="/kategori/{{ $item->id }}/edit"
                                    class="rounded-lg bg-yellow-500 px-3 py-2 text-xs font-medium text-white hover:bg-yellow-600">
                                    Edit
                                </a>


                                <form
                                    action="/kategori/{{ $item->id }}"
                                    method="POST">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="rounded-lg bg-red-600 px-3 py-2 text-xs font-medium text-white hover:bg-red-700"
                                        onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="3"
                            class="px-4 py-8 text-center text-gray-500">

                            Belum ada data kategori

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection