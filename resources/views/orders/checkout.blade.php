<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">
            💐 Checkout
        </h2>
    </x-slot>

    <div class="bg-gray-50 min-h-screen py-8 px-6">

        <form action="{{ route('orders.store') }}" method="POST">
    @csrf

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- ================= ROW 1 ================= --}}
        <div class="grid lg:grid-cols-3 gap-6">

            {{-- INFORMASI PEMESAN --}}
            <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-200 shadow-sm p-8">

                <div class="flex items-center gap-4 mb-8">

                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center">
                        <i data-lucide="user-round"
                           class="w-7 h-7 text-blue-600"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-2xl text-gray-800">
                            Informasi Pemesan
                        </h3>

                        <p class="text-gray-500">
                            Lengkapi data untuk pengambilan pesanan
                        </p>
                    </div>

                </div>

                <div class="space-y-5">

                    {{-- Nama --}}
                    <div>
                        <label class="block mb-2 text-sm font-semibold">
                            Nama Pemesan
                        </label>

                        <input type="text"
                               name="name"
                               required
                               class="w-full rounded-2xl border border-gray-300 p-4 focus:ring-pink-300 focus:border-pink-400">
                    </div>

                    {{-- HP --}}
                    <div>

                        <label class="block mb-2 text-sm font-semibold">
                            Nomor WhatsApp
                        </label>

                        <div class="flex rounded-2xl overflow-hidden border border-gray-300">

                            <span class="px-5 flex items-center bg-gray-100 font-semibold">
                                +62
                            </span>

                            <input type="text"
                                   name="phone"
                                   required
                                   minlength="10"
                                   maxlength="13"
                                   placeholder="81234567890"
                                   class="flex-1 p-4 outline-none"
                                   oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                        </div>

                    </div>

                    {{-- Tanggal --}}
                    <div>

                        <label class="block mb-2 text-sm font-semibold">
                            Tanggal Pengambilan
                        </label>

                        <input type="date"
                               name="pickup_date"
                               required
                               min="{{ date('Y-m-d') }}"
                               class="w-full rounded-2xl border border-gray-300 p-4">

                    </div>

                </div>

            </div>

            {{-- RINGKASAN --}}
            <div class="bg-white rounded-3xl shadow-sm border border-pink-100 p-8">

                <div class="flex items-center gap-4 mb-6">

                    <div class="w-14 h-14 rounded-2xl bg-pink-100 flex items-center justify-center">

                        <i data-lucide="receipt-text"
                           class="w-7 h-7 text-pink-600"></i>

                    </div>

                    <div>

                        <h3 class="font-bold text-xl">
                            Ringkasan Pesanan
                        </h3>

                        <p class="text-sm text-gray-500">
                            Detail produk yang dipesan
                        </p>

                    </div>

                </div>

                <div class="space-y-4 max-h-96 overflow-y-auto">

                    @foreach($cart as $item)

                    <div class="flex justify-between border-b pb-3">

                        <div class="flex-1">

    <p class="font-semibold text-gray-800">
        {{ $item->product->name }}
    </p>

    <p class="text-sm text-gray-500">
        {{ $item->quantity }} x Rp {{ number_format($item->product->price) }}
    </p>

    {{-- REQUEST --}}
    @if(!empty($item->request))

        <div class="mt-2 p-2 bg-pink-50 border border-pink-200 rounded-xl">

            <p class="text-xs font-semibold text-pink-600">
                Request:
            </p>

            <p class="text-sm text-gray-700">
                {{ $item->request }}
            </p>

        </div>

    @endif

</div>

                        <span class="font-bold text-pink-600">

                            Rp {{ number_format($item->product->price * $item->quantity) }}

                        </span>

                    </div>

                    @endforeach

                </div>

                <div class="mt-6 p-5 rounded-2xl bg-pink-50">

                    <div class="flex justify-between">

                        <span class="font-semibold">
                            Total
                        </span>

                        <span class="text-2xl font-bold text-pink-600">
                            Rp {{ number_format($total) }}
                        </span>

                    </div>

                </div>

            </div>

        </div>

        {{-- ================= ROW 2 ================= --}}
        <div class="grid lg:grid-cols-2 gap-6">

            {{-- METODE PEMBAYARAN --}}
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-8">

                <div class="flex items-center gap-4 mb-6">

                    <div class="w-14 h-14 rounded-2xl bg-purple-100 flex items-center justify-center">

                        <i data-lucide="wallet-cards"
                           class="w-7 h-7 text-purple-600"></i>

                    </div>

                    <div>

                        <h3 class="font-bold text-xl">
                            Metode Pembayaran
                        </h3>

                        <p class="text-gray-500 text-sm">
                            Pilih metode pembayaran
                        </p>

                    </div>

                </div>

                <div class="space-y-4">

                    <label class="flex gap-4 border rounded-2xl p-5 cursor-pointer hover:border-pink-400">

                        <input type="radio"
                               name="payment"
                               value="COD"
                               checked>

                        <div>

                            <p class="font-semibold">
                                Bayar di Toko (COD)
                            </p>

                            <p class="text-sm text-gray-500">
                                Bayar saat mengambil pesanan
                            </p>

                        </div>

                    </label>

                    <label class="flex gap-4 border rounded-2xl p-5 cursor-pointer hover:border-pink-400">

                        <input type="radio"
                               name="payment"
                               value="Payment Gateway">

                        <div>

                            <p class="font-semibold">
                                Payment Gateway
                            </p>

                            <p class="text-sm text-gray-500">
                                QRIS, Transfer Bank, E-Wallet
                            </p>

                        </div>

                    </label>

                </div>

            </div>

            {{-- LOKASI --}}
            <div class="bg-gradient-to-r from-pink-50 to-pink-100 border border-pink-200 rounded-3xl p-8 shadow-sm">

                <div class="flex items-center gap-4 mb-6">

                    <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center">

                        <i data-lucide="map-pinned"
                           class="w-7 h-7 text-green-600"></i>

                    </div>

                    <div>

                        <h3 class="font-bold text-xl">
                            Lokasi Pengambilan
                        </h3>

                        <p class="text-sm text-gray-500">
                            Ambil pesanan langsung di toko
                        </p>

                    </div>

                </div>

                <p class="font-bold text-pink-600 text-lg">
                    Missky Florist
                </p>

                <p class="text-gray-700 mt-2 leading-7">
                    Jl. Matah No.2, RT.007/RW.003,
                    Karang Taruna, Kec. Pelaihari,
                    Kabupaten Tanah Laut,
                    Kalimantan Selatan 70812
                </p>

                <a href="{{ env('STORE_MAPS_URL') }}"
                   target="_blank"
                   class="mt-5 inline-flex items-center gap-2
                          bg-gradient-to-r from-green-500 to-emerald-500
                          hover:from-green-600 hover:to-emerald-600
                          text-white px-6 py-3 rounded-2xl
                          shadow-lg">

                    <i data-lucide="navigation"></i>

                    Buka Google Maps

                </a>

            </div>

        </div>

        {{-- BUTTON --}}
        <button type="submit"
                class="w-full py-5 rounded-3xl text-lg font-bold text-white
                       bg-gradient-to-r from-pink-500 to-pink-400
                       hover:shadow-2xl transition">

            <span class="flex items-center justify-center gap-3">

                <i data-lucide="shopping-bag"></i>

                Buat Pesanan Sekarang

            </span>

        </button>

    </div>

</form>

    </div>
</x-app-layout>