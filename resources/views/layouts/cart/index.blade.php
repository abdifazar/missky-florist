<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl">🛒 Keranjang</h2>
    </x-slot>

    <div class="p-6">
        @if(session('cart') && count(session('cart')) > 0)

        <div class="bg-white shadow rounded-xl p-5 space-y-4">

            @foreach(session('cart') as $id => $item)
            <div class="flex justify-between items-center border-b pb-3">
                <div>
                    <h3 class="font-semibold">{{ $item['name'] }}</h3>
                    <p class="text-sm text-gray-500">
                        Rp {{ number_format($item['price']) }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <span>Qty: {{ $item['quantity'] }}</span>

                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button 
    style="font-weight: 900; font-size: 22px; color: red;">
    Hapus
</button>
                    </form>
                </div>
            </div>
            @endforeach

            <div class="flex justify-between font-bold text-lg">
                <span>Total</span>
                <span>
                    Rp {{ number_format(collect(session('cart'))->sum(fn($i)=>$i['price']*$i['quantity'])) }}
                </span>
            </div>

            <a href="{{ route('orders.checkout') }}"
               class="block text-center bg-pink-500 text-white py-2 rounded-lg hover:bg-pink-600">
                Checkout
            </a>

        </div>

        @else
        <div class="py-12 flex flex-col items-center justify-center">

    <div class="w-24 h-24 bg-pink-100 rounded-full flex items-center justify-center mb-4">

        <i data-lucide="shopping-cart"
           class="w-12 h-12 text-pink-500"></i>

    </div>

    <h3 class="text-xl font-bold text-gray-700 mb-2">
        Keranjang Masih Kosong
    </h3>

    <p class="text-gray-500 mb-6">
        Yuk pilih bouquet favorit dan tambahkan ke keranjang
    </p>

    <a href="{{ route('products.index') }}"
       class="inline-flex items-center gap-2
              bg-pink-500 hover:bg-pink-600
              text-white px-6 py-3 rounded-2xl
              font-semibold shadow-lg transition">

        <i data-lucide="shopping-bag"
           class="w-5 h-5"></i>

        Belanja Sekarang

    </a>

</div>
        @endif
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>

<script>
    lucide.createIcons();
</script>

</x-app-layout>