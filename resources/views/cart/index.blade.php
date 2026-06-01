<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl">🛒 Keranjang</h2>
    </x-slot>

    <div class="p-6">

        @if($cart->count() > 0)

        <div class="grid lg:grid-cols-3 gap-6">

            <!-- LIST PRODUK -->
            <div class="lg:col-span-2 space-y-4">

                @foreach($cart as $item)
                @php
                    $product = $item->product;
                    $price = $product->price ?? 0;
                    $subtotal = $price * $item->quantity;
                @endphp

                <div class="bg-white p-4 rounded-xl shadow flex items-center gap-4 hover:shadow-md transition">

                    <!-- IMAGE -->
                    <img 
                        src="{{ $product && $product->image 
                            ? asset('storage/'.$product->image) 
                            : 'https://via.placeholder.com/80' }}"
                        class="w-20 h-20 rounded-lg object-cover border">

                    <!-- INFO -->
                    <div class="flex-1">

                        <h3 class="font-semibold text-gray-800">
                            {{ $product->name ?? 'Produk tidak tersedia' }}
                        </h3>

                        <p class="text-pink-500 font-bold">
                            Rp {{ number_format($price, 0, ',', '.') }}
                        </p>

                        <!-- QTY CONTROL -->
                        <div class="flex items-center mt-2 gap-2">

                            <form action="{{ route('cart.decrease', $item->id) }}" method="POST">
                                @csrf
                                <button class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">-</button>
                            </form>

                            <span class="px-2">{{ $item->quantity }}</span>

                            <form action="{{ route('cart.increase', $item->id) }}" method="POST">
                                @csrf
                                <button class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">+</button>
                            </form>

                        </div>

                        <!-- SUBTOTAL -->
                        <p class="text-sm text-gray-500 mt-2">
                            Subtotal: Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </p>

                    </div>

                    {{-- REQUEST --}}
                        <form action="{{ route('cart.request', $item->id) }}"
                            method="POST"
                            class="mt-3">

                            @csrf
                            @method('PUT')

                            <textarea
                                name="request"
                                rows="2"
                                class="w-full border rounded-xl p-2 text-sm"
                                placeholder="Tambahkan request/catatan...">{{ $item->request }}</textarea>

                            <button
                                type="submit"
                                class="mt-2 bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-xl text-xs font-bold">

                                Simpan Request

                            </button>

                        </form>

                    <!-- REMOVE -->
                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-4 py-2 rounded-lg">
    <strong>Hapus</strong>
</button>
                    </form>

                </div>
                @endforeach

            </div>

            <!-- RINGKASAN -->
            <div class="bg-white p-5 rounded-xl shadow h-fit sticky top-5">

                <h3 class="font-bold mb-4 text-lg">Ringkasan Belanja</h3>

                <div class="flex justify-between mb-2 text-sm">
                    <span>Total Item</span>
                    <span>{{ $cart->sum('quantity') }}</span>
                </div>

                <div class="flex justify-between mb-4 font-semibold text-lg">
                    <span>Total</span>
                    <span class="text-pink-500">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

                <a href="{{ route('orders.checkout') }}"
                   class="block text-center bg-pink-500 text-white py-3 rounded-lg hover:bg-pink-600 transition font-semibold">
                    Checkout
                </a>

                <form action="{{ route('cart.clear') }}" method="POST" class="mt-3">
                    @csrf
                    @method('DELETE')
                    <button class="w-full text-sm text-gray-500 hover:text-red-500">
                        Kosongkan Keranjang
                    </button>
                </form>

            </div>

        </div>

        @else

        <!-- EMPTY STATE -->
        <div class="text-center mt-20">

            <p class="text-gray-500 text-lg mb-4">
                Keranjang kamu masih kosong 😢
            </p>

            <a href="{{ route('products.index') }}"
               class="bg-pink-500 text-white px-6 py-2 rounded-lg hover:bg-pink-600 transition">
                Belanja Sekarang
            </a>

        </div>

        @endif

    </div>
</x-app-layout>