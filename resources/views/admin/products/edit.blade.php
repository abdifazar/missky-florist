<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Produk: {{ $product->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Foto Bouquet (Kosongkan jika tidak diubah)</label>
                        <input type="file" name="image" class="w-full border border-gray-300 p-2 rounded-lg">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Nama Bouquet</label>
                        <input type="text" name="name" value="{{ $product->name }}" class="w-full border-gray-300 rounded-lg" required>
                    </div>

                    <div class="mb-4">
    <label class="block text-gray-700">Kategori</label>
    <select name="category_id" class="w-full border-gray-300 rounded-lg" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}"
                {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
</div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Deskripsi</label>
                        <textarea name="description" class="w-full border-gray-300 rounded-lg" rows="5" required>{{ $product->description }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700">Harga (Rp)</label>
                            <input type="number" name="price" value="{{ $product->price }}" class="w-full border-gray-300 rounded-lg" required>
                        </div>
                        <div>
                            <label class="block text-gray-700">Stok</label>
                            <input type="number" name="stock" value="{{ $product->stock }}" class="w-full border-gray-300 rounded-lg" required>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Batal</a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Update Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>