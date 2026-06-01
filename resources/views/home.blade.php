<x-app-layout>

    

<div class="bg-gray-50 min-h-screen">

    {{-- HERO --}}
    <section class="bg-gradient-to-r from-pink-100 via-white to-purple-100 py-16 px-6">

        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-10 items-center">

            <div>

                <p class="text-pink-500 font-semibold tracking-wide">
                    MISSKY FLORIST
                </p>

                <div class="flex items-center gap-3 mb-3">

    <div class="w-14 h-14 bg-pink-100 rounded-2xl flex items-center justify-center">

        <i data-lucide="flower-2"
           class="w-8 h-8 text-pink-500"></i>

    </div>

    <h1 class="text-5xl font-extrabold text-gray-800 leading-tight">
        Kirim Kebahagiaan <br>
        Lewat Buket Spesial
    </h1>

</div>

                <p class="text-gray-500 mt-4 max-w-lg">
                    Temukan berbagai pilihan buket bunga, buket coklat,
                    boneka dan hadiah spesial untuk orang tersayang.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">

                    <a href="{{ route('products.index') }}"
                       class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-full shadow-lg transition">

                        Belanja Sekarang

                    </a>

                    <a href="{{ route('products.index') }}"
                       class="border border-gray-300 px-6 py-3 rounded-full hover:bg-white transition">

                        Lihat Katalog

                    </a>

                </div>

            </div>

            <div>

                <img src="{{ asset('images/nyoba.jpg') }}"
                     alt="Missky Florist"
                     class="rounded-3xl shadow-xl w-full">

            </div>

        </div>

    </section>




    {{-- PROMO --}}
    <section class="max-w-7xl mx-auto py-12 px-6 grid md:grid-cols-2 gap-6">

        <div class="bg-gradient-to-r from-pink-500 to-purple-500 text-white rounded-3xl p-8 shadow-lg">

            <h3 class="text-2xl font-bold mb-2">
                Buket Coklat
            </h3>

            <p>
                Hadiah manis untuk momen spesial
            </p>

            <p class="font-bold mt-4">
                Mulai Rp 25.000
            </p>

        </div>

        <div class="bg-gradient-to-r from-yellow-400 to-orange-400 text-white rounded-3xl p-8 shadow-lg">

            <h3 class="text-2xl font-bold mb-2">
                Buket Bunga
            </h3>

            <p>
                Rangkaian bunga terbaik untuk orang tersayang
            </p>

            <p class="font-bold mt-4">
                Mulai Rp 50.000
            </p>

        </div>

    </section>

        {{-- PRODUK TERBARU --}}
    <section class="max-w-7xl mx-auto py-14 px-6">

        <div class="flex justify-between items-center mb-8">

            <h2 class="text-3xl font-bold text-gray-800">
                Produk Terbaru
            </h2>

            <a href="{{ route('products.index') }}"
               class="text-pink-500 font-semibold">

                Lihat Semua →

            </a>

        </div>

        <div class="grid md:grid-cols-4 gap-6">

            @foreach($latestProducts as $product)

                <div class="bg-white rounded-3xl shadow hover:shadow-xl transition">

                    <img src="{{ asset('storage/'.$product->image) }}"
                         class="w-full h-56 object-cover rounded-t-3xl">

                    <div class="p-5">

                        <h3 class="font-bold text-gray-800">
                            {{ $product->name }}
                        </h3>

                        <p class="text-pink-600 font-bold mt-2">
                            Rp {{ number_format($product->price,0,',','.') }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </section>

    {{-- KEUNGGULAN --}}
    <section class="bg-gray-100 py-14">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-10">

                <h2 class="text-3xl font-bold text-gray-800">
                    Mengapa Memilih Kami?
                </h2>

            </div>

            <div class="grid md:grid-cols-3 gap-8">

                <div class="bg-white rounded-3xl p-6 shadow">

                    <div class="w-14 h-14 bg-pink-100 rounded-2xl flex items-center justify-center mb-4">

    <i data-lucide="flower-2"
       class="w-7 h-7 text-pink-500"></i>

</div>

                    <h3 class="font-bold text-lg mb-2">
                        Produk Berkualitas
                    </h3>

                    <p class="text-gray-500">
                        Bunga segar dan rangkaian terbaik untuk berbagai acara.
                    </p>

                </div>

                <div class="bg-white rounded-3xl p-6 shadow">

                    <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center mb-4">

    <i data-lucide="gift"
       class="w-7 h-7 text-purple-500"></i>

</div>

                    <h3 class="font-bold text-lg mb-2">
                        Custom Request
                    </h3>

                    <p class="text-gray-500">
                        Pelanggan dapat menambahkan request khusus sesuai kebutuhan.
                    </p>

                </div>

                <div class="bg-white rounded-3xl p-6 shadow">

                    <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center mb-4">

    <i data-lucide="credit-card"
       class="w-7 h-7 text-green-500"></i>

</div>

                    <h3 class="font-bold text-lg mb-2">
                        Pembayaran Mudah
                    </h3>

                    <p class="text-gray-500">
                        Mendukung COD dan Payment Gateway Midtrans.
                    </p>

                </div>

            </div>

        </div>

    </section>





    {{-- FOOTER --}}
    <footer class="bg-gray-800 text-white py-8 text-center">

        <p>
            © {{ date('Y') }} Missky Florist. All rights reserved.
        </p>

    </footer>

</div>

<script src="https://unpkg.com/lucide@latest"></script>

<script>
    lucide.createIcons();
</script>

</x-app-layout>