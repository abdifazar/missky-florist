<x-app-layout>

    <div class="bg-gray-50 min-h-screen py-8 px-6">

        <div class="max-w-7xl mx-auto">

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

                <!-- TITLE -->
                <div>
    <div class="flex items-center gap-3 mb-2">

        <div class="w-12 h-12 bg-pink-100 rounded-2xl flex items-center justify-center shadow">

            <i data-lucide="flower-2" class="w-6 h-6 text-pink-500"></i>

        </div>

        <h2 class="text-3xl font-black text-gray-800">
            KATALOG PRODUK
        </h2>

    </div>
</div>

                <!-- SEARCH -->
                <form action="{{ route('products.index') }}" method="GET"
                      class="relative w-full md:w-96">

                    {{-- CATEGORY TETAP --}}
                    @if(request('category'))
                        <input type="hidden" 
                               name="category" 
                               value="{{ request('category') }}">
                    @endif

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari produk..."
                           class="w-full bg-white border border-gray-200 
                                  rounded-2xl pl-12 pr-4 py-3
                                  shadow-sm focus:ring-2 focus:ring-pink-300
                                  focus:outline-none">

                    <!-- ICON -->
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-5 h-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M21 21l-4.35-4.35m1.85-5.15
                                     a7 7 0 11-14 0
                                     a7 7 0 0114 0z" />

                        </svg>

                    </div>

                </form>

            </div>


            <!-- FILTER KATEGORI -->
            <div class="flex flex-wrap gap-3 mb-8">

                <!-- Semua -->
                <a href="{{ route('products.index') }}"
                   class="px-5 py-2 rounded-full text-sm font-semibold transition

                   {{ request('category') == null 
                        ? 'bg-pink-500 text-white shadow-lg' 
                        : 'bg-white border border-gray-200 text-gray-700 hover:bg-pink-50' }}">

                    Semua

                </a>


                @foreach($categories as $cat)

                <a href="{{ route('products.index', [
                        'category' => $cat->id,
                        'search' => request('search')
                    ]) }}"

                   class="px-5 py-2 rounded-full text-sm font-semibold transition

                   {{ request('category') == $cat->id
                        ? 'bg-pink-500 text-white shadow-lg'
                        : 'bg-white border border-gray-200 text-gray-700 hover:bg-pink-50' }}">

                    {{ $cat->name }}

                </a>

                @endforeach

            </div>


            <!-- GRID PRODUK -->
            <div class="grid sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">

                @forelse ($products as $product)

                <div class="group bg-white rounded-3xl border border-gray-100 
                            shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden">

                    <!-- GAMBAR -->
                    <a href="{{ route('products.show', $product->slug) }}"
                       class="block overflow-hidden">

                        <img src="{{ asset('storage/'.$product->image) }}"
                             class="w-full h-56 object-cover
                                    group-hover:scale-110
                                    transition duration-500">

                    </a>


                    <!-- CONTENT -->
                    <div class="p-5">

                        <!-- NAMA -->
                        <h3 class="font-bold text-lg text-gray-800 line-clamp-1">

                            {{ $product->name }}

                        </h3>


                        <!-- HARGA -->
                        <p class="text-pink-500 font-black text-xl mt-2">

                            Rp {{ number_format($product->price,0,',','.') }}

                        </p>


                        <!-- STOK -->
                        <p class="text-sm text-gray-500 mt-1">

                            Stok: {{ $product->stock }}

                        </p>


                        <!-- BUTTON -->
                        @auth

                        <form action="{{ route('cart.add', $product->id) }}"
                            method="POST"
                            class="mt-5">

                            @csrf

                            <button type="submit"
                                    class="inline-flex items-center gap-2
          bg-gradient-to-r from-pink-500 to-pink-600
          text-white px-5 py-3 rounded-2xl
          font-semibold shadow-md
          hover:shadow-lg hover:scale-105 transition">

    <i data-lucide="circle-plus" class="w-5 h-5"></i>

                                Tambah ke Keranjang

                            </button>

                        </form>

                        @else

                        <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-2
          bg-gradient-to-r from-pink-500 to-pink-600
          text-white px-5 py-3 rounded-2xl
          font-semibold shadow-md
          hover:shadow-lg hover:scale-105 transition">

    <i data-lucide="circle-plus" class="w-5 h-5"></i>

    Tambah ke Keranjang

</a>

                        @endauth

                    </div>

                </div>

                @empty

                <div class="col-span-full">

                    <div class="bg-white rounded-3xl p-10 text-center shadow">

                        <div class="text-6xl mb-4">
                            🌸
                        </div>

                        <h3 class="text-2xl font-bold text-gray-700">
                            Produk Tidak Ditemukan
                        </h3>

                        <p class="text-gray-500 mt-2">
                            Coba gunakan kata kunci lain
                        </p>

                    </div>

                </div>

                @endforelse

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