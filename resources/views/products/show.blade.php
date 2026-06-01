<x-app-layout>

<div class="max-w-7xl mx-auto py-10 px-6">

    <div class="grid md:grid-cols-2 gap-10 items-start">

        <!-- GAMBAR -->
        <div>
            <img src="{{ asset('storage/'.$product->image) }}"
                 class="w-full rounded-3xl shadow-lg object-cover">
        </div>

        <!-- DETAIL -->
        <div>

            <!-- NAMA -->
            <h1 class="text-4xl font-bold text-gray-800 mb-4">
                {{ $product->name }}
            </h1>

            <!-- HARGA -->
            <p class="text-3xl font-extrabold text-pink-500 mb-4">
                Rp {{ number_format($product->price,0,',','.') }}
            </p>

            <!-- DESKRIPSI -->
            <p class="text-gray-600 leading-relaxed mb-4">
                {{ $product->description }}
            </p>

            <!-- STOK -->
            <p class="text-gray-500 mb-6">
                Stok:
                <span class="font-semibold">
                    {{ $product->stock }}
                </span>
            </p>

            <!-- FORM -->
            @auth

<form action="{{ route('cart.add', $product->id) }}" method="POST">

    @csrf

                <!-- JUMLAH -->
                <div class="mb-5">

                    <label class="font-semibold text-gray-700 block mb-2">
                        Jumlah
                    </label>

                    <input type="number"
                           name="quantity"
                           min="1"
                           value="1"
                           class="w-32 border border-gray-300 rounded-xl px-4 py-2 focus:ring-pink-400 focus:border-pink-400">

                </div>

                <!-- REQUEST -->
                <div class="mb-6">

                    <label class="font-semibold text-gray-700 block mb-2">
                        Request / Catatan
                    </label>

                    <textarea
                        name="request"
                        rows="4"
                        placeholder="Contoh: kartu ucapan Happy Birthday, wrapping warna pink, dll..."
                        class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:ring-pink-400 focus:border-pink-400"></textarea>

                </div>

                <!-- BUTTON -->
                <div class="grid grid-cols-2 gap-3 mt-6">

    {{-- CHAT --}}
    @auth

<a href="{{ route('chat.product', $product->id) }}"
   class="flex items-center justify-center gap-2
          border-2 border-pink-500 text-pink-600
          py-4 rounded-2xl font-semibold">

    <i data-lucide="message-circle"></i>
    Chat

</a>

@else

<a href="{{ route('login') }}"
   class="flex items-center justify-center gap-2
          border-2 border-pink-500 text-pink-600
          py-4 rounded-2xl font-semibold">

    <i data-lucide="message-circle"></i>
    Chat

</a>

@endauth

    {{-- KERANJANG --}}
    <button type="submit"
        class="flex items-center justify-center gap-2
               bg-pink-500 hover:bg-pink-600
               text-white
               py-4 rounded-2xl
               font-bold
               shadow-lg
               transition">

        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.3 4.2A1 1 0 007 18h12M9 21a1 1 0 100-2 1 1 0 000 2zm10 0a1 1 0 100-2 1 1 0 000 2z"/>
        </svg>

        Tambah ke Keranjang
    </button>

    </form>

@else

<a href="{{ route('login') }}"
   class="flex items-center justify-center gap-2
          bg-pink-500 hover:bg-pink-600
          text-white
          py-4 rounded-2xl
          font-bold
          shadow-lg
          transition">

    Tambah ke Keranjang

</a>

@endauth

</div>

            </form>

            <!-- BACK -->
            <a href="{{ route('products.index') }}"
               class="inline-block mt-6 text-gray-500 hover:text-pink-500 transition">

                ← Kembali ke katalog

            </a>

        </div>

    </div>

</div>

<script>

function harusLogin(){

    Swal.fire({
        icon:'warning',
        title:'Login Diperlukan',
        text:'Silakan login terlebih dahulu untuk menambahkan produk ke keranjang',
        confirmButtonText:'Login'
    }).then(() => {

        window.location.href =
            "{{ route('login') }}";

    });

}

</script>

</x-app-layout>