<x-app-layout>
    <x-slot name="header">
        <h2>Edit Kategori</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="text" name="name"
                value="{{ $category->name }}"
                class="border p-2 w-full mb-3">

            <textarea name="description"
                class="border p-2 w-full mb-3">{{ $category->description }}</textarea>

            <button class="bg-pink-500 text-white px-4 py-2 rounded">
                Update
            </button>
        </form>
    </div>
</x-app-layout>