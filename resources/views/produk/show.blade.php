@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            Detail Produk
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Informasi detail produk
        </p>
    </div>

    <div class="max-w-3xl overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-white/[0.03]">

        <table class="w-full text-left">

            <tr class="border-b border-gray-200 dark:border-gray-700">
                <td class="w-2/5 bg-gray-50 px-6 py-5 font-semibold text-gray-700 dark:bg-gray-800 dark:text-white">
                    Kategori Produk
                </td>

                <td class="px-6 py-5 text-gray-700 dark:text-gray-300">
                    {{ $kategori }}
                </td>
            </tr>

            <tr class="border-b border-gray-200 dark:border-gray-700">
                <td class="bg-gray-50 px-6 py-5 font-semibold text-gray-700 dark:bg-gray-800 dark:text-white">
                    Nama Produk
                </td>

                <td class="px-6 py-5 text-gray-700 dark:text-gray-300">
                    {{ $nama }}
                </td>
            </tr>

            <tr class="border-b border-gray-200 dark:border-gray-700">
                <td class="bg-gray-50 px-6 py-5 font-semibold text-gray-700 dark:bg-gray-800 dark:text-white">
                    Stok
                </td>

                <td class="px-6 py-5 text-gray-700 dark:text-gray-300">
                    {{ $stok }}
                </td>
            </tr>

            <tr>
                <td class="bg-gray-50 px-6 py-5 font-semibold text-gray-700 dark:bg-gray-800 dark:text-white">
                    Harga Produk
                </td>

                <td class="px-6 py-5 font-medium text-gray-700 dark:text-gray-300">
                    Rp{{ number_format($harga, 0, ',', '.') }}
                </td>
            </tr>

        </table>

    </div>

    <div class="mt-5">
        <a
            href="/produk"
            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-white">
            ← Kembali ke Produk
        </a>
    </div>

</div>

@endsection