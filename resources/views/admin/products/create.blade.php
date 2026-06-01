<x-app-layout>

<x-slot name="header">
    <div class="flex justify-between items-center">

        <div>
            <h2 class="text-2xl font-black text-gray-800">
                Tambah Produk Baru
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Tambahkan bouquet baru ke katalog Missky Florist 🌸
            </p>
        </div>

        <div class="bg-white border border-pink-100 shadow-sm px-4 py-2 rounded-2xl">
            <p class="text-sm text-gray-500">
                {{ now()->format('d F Y') }}
            </p>
        </div>

    </div>
</x-slot>


<div class="py-10 bg-gray-50 min-h-screen">

<div class="max-w-5xl mx-auto px-4">

    <div class="bg-white rounded-[2rem] shadow-xl border border-gray-100 overflow-hidden">


        {{-- HEADER CARD --}}
        <div class="bg-gradient-to-r from-pink-500 to-pink-400 px-8 py-6">

            <div class="flex items-center gap-4">

                <div class="bg-white/20 backdrop-blur-md p-4 rounded-2xl">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-8 h-8 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 4v16m8-8H4" />

                    </svg>

                </div>

                <div>

                    <h3 class="text-2xl font-bold text-white">
                        Form Tambah Produk
                    </h3>

                    <p class="text-pink-100 text-sm mt-1">
                        Lengkapi informasi produk dengan benar
                    </p>

                </div>

            </div>

        </div>


        {{-- FORM --}}
        <div class="p-8">

            <form action="{{ route('admin.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf


                {{-- FOTO --}}
                <div class="mb-8">

                    <label class="block text-gray-800 font-bold mb-3">
                        Foto Produk
                    </label>

                    <div class="border-2 border-dashed border-pink-200 rounded-3xl p-8 bg-pink-50">

                        <input type="file"
                               name="image"
                               class="w-full bg-white border border-gray-200 rounded-2xl px-4 py-3
                                      focus:ring-2 focus:ring-pink-300 focus:outline-none"
                               accept="image/*">

                        <p class="text-sm text-gray-500 mt-3">
                            Upload gambar produk dengan format JPG, JPEG, atau PNG.
                            Maksimal ukuran file 2MB.
                        </p>

                    </div>

                    @error('image')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- NAMA --}}
                <div class="mb-6">

                    <label class="block text-gray-800 font-bold mb-2">
                        Nama Produk
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Bouquet Mawar Premium"
                           class="w-full border border-gray-300 rounded-2xl px-5 py-3
                                  focus:ring-2 focus:ring-pink-300 focus:border-pink-400">

                    <p class="text-sm text-gray-500 mt-2">
                        Masukkan nama produk.
                    </p>

                    @error('name')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- KATEGORI --}}
                <div class="mb-6">

                    <label class="block text-gray-800 font-bold mb-2">
                        Kategori Produk
                    </label>

                    <select name="category_id"
                            class="w-full border border-gray-300 rounded-2xl px-5 py-3
                                   focus:ring-2 focus:ring-pink-300 focus:border-pink-400">

                        <option value="">
                            -- Pilih Kategori --
                        </option>

                        @foreach($categories as $cat)

                        <option value="{{ $cat->id }}"
                            {{ old('category_id') == $cat->id ? 'selected' : '' }}>

                            {{ $cat->name }}

                        </option>

                        @endforeach

                    </select>

                    <p class="text-sm text-gray-500 mt-2">
                        Pilih kategori sesuai jenis bouquet.
                    </p>

                </div>


                {{-- DESKRIPSI --}}
                <div class="mb-6">

                    <label class="block text-gray-800 font-bold mb-2">
                        Deskripsi Produk
                    </label>

                    <textarea name="description"
                              rows="5"
                              placeholder="Tulis deskripsi produk..."
                              class="w-full border border-gray-300 rounded-2xl px-5 py-4
                                     focus:ring-2 focus:ring-pink-300 focus:border-pink-400">{{ old('description') }}</textarea>

                    <p class="text-sm text-gray-500 mt-2">
                        Jelaskan detail bouquet seperti jenis bunga, warna, ukuran, dll.
                    </p>

                    @error('description')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- HARGA & STOK --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">


                    {{-- HARGA --}}
                    <div>

                        <label class="block text-gray-800 font-bold mb-2">
                            Harga Produk
                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-semibold">
                                Rp
                            </span>

                            <input type="number"
                                   name="price"
                                   value="{{ old('price') }}"
                                   placeholder="150000"
                                   class="w-full border border-gray-300 rounded-2xl pl-12 pr-4 py-3
                                          focus:ring-2 focus:ring-pink-300 focus:border-pink-400">

                        </div>

                        <p class="text-sm text-gray-500 mt-2">
                            Masukkan harga produk.
                        </p>

                    </div>


                    {{-- STOK --}}
                    <div>

                        <label class="block text-gray-800 font-bold mb-2">
                            Stok Produk
                        </label>

                        <input type="number"
                               name="stock"
                               value="{{ old('stock') }}"
                               placeholder="10"
                               class="w-full border border-gray-300 rounded-2xl px-5 py-3
                                      focus:ring-2 focus:ring-pink-300 focus:border-pink-400">

                        <p class="text-sm text-gray-500 mt-2">
                            Masukkan jumlah stok tersedia.
                        </p>

                    </div>

                </div>


                {{-- BUTTON --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3 border-t border-gray-100 pt-6">

                    {{-- BATAL --}}
                    <a href="{{ route('admin.products.index') }}"
                       class="px-6 py-3 rounded-2xl border border-gray-300 text-gray-700 font-semibold text-center hover:bg-gray-100 transition">

                        Batal

                    </a>


                    {{-- SUBMIT --}}
                    <button type="submit"
                            class="px-8 py-3 rounded-2xl bg-gradient-to-r from-pink-500 to-pink-400
                                   text-white font-bold shadow-lg hover:scale-105
                                   hover:shadow-xl transition-all duration-300">

                        Simpan Produk

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</div>

</x-app-layout>