<x-app-layout>
    <x-slot name="header">
        <h2>Tambah Kategori</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="Nama Kategori"
                class="border p-2 w-full mb-3">

            <textarea name="description" placeholder="Deskripsi"
                class="border p-2 w-full mb-3"></textarea>

            <button class="bg-pink-500 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>