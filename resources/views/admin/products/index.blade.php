<x-app-layout>

<x-slot name="header">
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📦 Dashboard Admin - Manajemen Produk
        </h2>

        <span class="text-sm text-gray-500">
            {{ now()->format('d M Y') }}
        </span>
    </div>
</x-slot>

<div class="py-12 bg-gray-50">

<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">

        <div>
            <h3 class="text-2xl font-bold text-gray-800">
                Daftar Produk 
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Kelola seluruh produk toko Missky Florist
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}"
   class="inline-flex items-center gap-2
          bg-gradient-to-r from-pink-500 to-pink-600
          text-white px-5 py-3 rounded-2xl
          font-semibold shadow-md
          hover:shadow-lg hover:scale-105 transition">

    <i data-lucide="shopping-bag" class="w-5 h-5"></i>

    Tambah Produk

</a>

    </div>


    {{-- FILTER KATEGORI --}}
<div x-data="{ openFilter: false }" class="mb-8">

    {{-- BUTTON FILTER --}}
    <button
        @click="openFilter = !openFilter"
        class="flex items-center gap-2 bg-white border border-gray-200 shadow-sm px-5 py-3 rounded-2xl hover:shadow-md transition">

        {{-- ICON --}}
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5 text-pink-500"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2
                     a1 1 0 01-.293.707L14 13.414V19
                     a1 1 0 01-.553.894l-4 2A1 1 0 018 21v-7.586
                     L3.293 6.707A1 1 0 013 6V4z" />

        </svg>

        <span class="font-semibold text-gray-700">
            Filter Kategori
        </span>

        {{-- ARROW --}}
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-4 h-4 text-gray-500 transition-transform duration-300"
             :class="{ 'rotate-180': openFilter }"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7" />

        </svg>

    </button>


    {{-- FILTER CONTENT --}}
    <div
        x-show="openFilter"
        x-transition
        class="bg-white rounded-3xl p-5 shadow-sm border border-gray-200 mt-4">

        <div class="flex flex-wrap gap-3 items-center">

            {{-- SEMUA --}}
            <a href="{{ route('admin.products.index') }}"
               class="px-5 py-2 rounded-full text-sm font-semibold transition

               {{ request('category') == null
                    ? 'bg-pink-500 text-white shadow'
                    : 'bg-gray-100 text-gray-700 hover:bg-pink-100' }}">

                Semua

            </a>


            {{-- LIST KATEGORI --}}
            @foreach($categories as $category)

            <a href="{{ route('admin.products.index', ['category' => $category->id]) }}"
               class="px-5 py-2 rounded-full text-sm font-semibold transition

               {{ request('category') == $category->id
                    ? 'bg-pink-500 text-white shadow'
                    : 'bg-gray-100 text-gray-700 hover:bg-pink-100' }}">

                {{ $category->name }}

            </a>

            @endforeach

        </div>

    </div>

</div>


    {{-- GRID PRODUK --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        @forelse ($products as $product)

        <div class="bg-white rounded-[2rem] p-4 
                    border border-gray-200
                    shadow-sm hover:shadow-xl hover:-translate-y-1
                    transition-all duration-300">

            {{-- IMAGE --}}
            <img
            src="{{ asset('storage/'.$product->image) }}"
            class="w-full h-48 object-cover rounded-2xl mb-4 border border-gray-200">

            {{-- CATEGORY --}}
            <div class="mb-2">
                <span class="bg-pink-100 text-pink-600 text-xs px-3 py-1 rounded-full font-semibold">
                    {{ $product->category->name ?? 'Tidak ada kategori' }}
                </span>
            </div>

            {{-- TITLE --}}
            <h3 class="font-bold text-gray-800 text-lg">
                {{ $product->name }}
            </h3>

            {{-- DESC --}}
            <p class="text-gray-500 text-sm mt-1">
                {{ Str::limit($product->description,50) }}
            </p>

            {{-- PRICE --}}
            <p class="text-pink-600 font-black mt-3 text-lg">
                Rp {{ number_format($product->price,0,',','.') }}
            </p>

            {{-- STOCK --}}
            <p class="text-sm text-gray-500 mt-1">
                Stok: {{ $product->stock }}
            </p>

            {{-- BUTTON --}}
            <div class="mt-4 flex gap-2">

                {{-- DETAIL --}}
                <a
                href="{{ route('admin.products.show',$product->id) }}"
                class="flex-1 text-center py-2 border border-gray-300 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-100 transition">
                    Detail
                </a>

                {{-- EDIT --}}
                <a
                href="{{ route('admin.products.edit',$product->id) }}"
                class="flex-1 text-center py-2 bg-yellow-400 text-white rounded-xl text-sm font-semibold hover:bg-yellow-500 transition">
                    Edit
                </a>

                {{-- DELETE --}}
                <form
                action="{{ route('admin.products.destroy',$product->id) }}"
                method="POST"
                class="flex-1">

                @csrf
                @method('DELETE')

                <button
                onclick="return confirm('Yakin ingin menghapus produk ini?')"
                class="w-full py-2 bg-red-500 text-white rounded-xl text-sm font-semibold hover:bg-red-600 transition">
                    Hapus
                </button>

                </form>

            </div>

        </div>

        @empty

        <div class="col-span-full">

            <div class="bg-white rounded-3xl p-10 text-center border border-gray-200 shadow-sm">

                <h3 class="text-xl font-bold text-gray-700">
                    Produk tidak ditemukan
                </h3>

                <p class="text-gray-500 mt-2">
                    Tidak ada produk pada kategori ini.
                </p>

            </div>

        </div>

        @endforelse

    </div>

</div>
</div>

</x-app-layout>