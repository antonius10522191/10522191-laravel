<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">

    {{-- Customers --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">

        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            <svg
                class="fill-gray-800 dark:fill-white/90"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M8.80443 5.60156C7.59109 5.60156 6.60749 6.58517 6.60749 7.79851C6.60749 9.01185 7.59109 9.99545 8.80443 9.99545C10.0178 9.99545 11.0014 9.01185 11.0014 7.79851C11.0014 6.58517 10.0178 5.60156 8.80443 5.60156ZM5.10749 7.79851C5.10749 5.75674 6.76267 4.10156 8.80443 4.10156C10.8462 4.10156 12.5014 5.75674 12.5014 7.79851C12.5014 9.84027 10.8462 11.4955 8.80443 11.4955C6.76267 11.4955 5.10749 9.84027 5.10749 7.79851Z"
                    fill=""
                />
            </svg>
        </div>

        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Customers
                </span>

                <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">
                    {{ number_format($totalPelanggan) }}
                </h4>
            </div>
        </div>

    </div>


    {{-- Products --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">

        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            <svg
                class="fill-gray-800 dark:fill-white/90"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M4 4H20V8H4V4ZM4 10H20V20H4V10ZM7 13H17V15H7V13ZM7 17H14V19H7V17Z"
                    fill=""
                />
            </svg>
        </div>

        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Products
                </span>

                <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">
                    {{ number_format($totalProduk) }}
                </h4>
            </div>
        </div>

    </div>


    {{-- Categories --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">

        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            <svg
                class="fill-gray-800 dark:fill-white/90"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M4 4H10V10H4V4ZM14 4H20V10H14V4ZM4 14H10V20H4V14ZM14 14H20V20H14V14Z"
                    fill=""
                />
            </svg>
        </div>

        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Categories
                </span>

                <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">
                    {{ number_format($totalKategori) }}
                </h4>
            </div>
        </div>

    </div>


    {{-- Total Stock --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">

        <div class="flex items-center justify-center w-12 h-12 bg-gray-100 rounded-xl dark:bg-gray-800">
            <svg
                class="fill-gray-800 dark:fill-white/90"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M4 5H20V8H4V5ZM5 10H19V20H5V10ZM8 12V18H10V12H8ZM12 12V18H14V12H12ZM16 12V18H18V12H16Z"
                    fill=""
                />
            </svg>
        </div>

        <div class="flex items-end justify-between mt-5">
            <div>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Total Stock
                </span>

                <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">
                    {{ number_format($totalStok) }}
                </h4>
            </div>
        </div>

    </div>

</div>