<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800">
            📦 Detail Produk
        </h2>
    </x-slot>

    <div class="min-h-screen flex items-center justify-center p-6">

        <div class="bg-white shadow-xl rounded-3xl p-8 max-w-5xl w-full">

            <div class="grid md:grid-cols-2 gap-10 items-center">

                <!-- GAMBAR -->
                <div class="flex justify-center">

                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             class="w-full max-w-md rounded-3xl shadow-lg object-cover">
                    @endif

                </div>

                <!-- DETAIL -->
                <div>

                    <h1 class="text-4xl font-bold text-gray-800 mb-6">
                        {{ $product->name }}
                    </h1>

                    <div class="space-y-4 text-lg">

                        <div class="bg-pink-50 p-4 rounded-2xl">
                            <p class="font-semibold text-gray-600">
                                Harga
                            </p>

                            <p class="text-3xl font-bold text-pink-500">
                                Rp {{ number_format($product->price) }}
                            </p>
                        </div>

                        <div class="bg-blue-50 p-4 rounded-2xl">
                            <p class="font-semibold text-gray-600">
                                Stok
                            </p>

                            <p class="text-2xl font-bold text-blue-500">
                                {{ $product->stock }}
                            </p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-2xl">
                            <p class="font-semibold text-gray-600 mb-2">
                                Deskripsi
                            </p>

                            <p class="text-gray-700 leading-relaxed">
                                {{ $product->description }}
                            </p>
                        </div>

                    </div>

                    <!-- BUTTON -->
                    <div class="mt-8">

                        <a href="{{ route('admin.products.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl transition">
                            ← Kembali
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>
</x-app-layout>