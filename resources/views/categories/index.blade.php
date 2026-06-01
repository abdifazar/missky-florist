<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl">
            📂 Kategori
        </h2>
    </x-slot>

    <div class="p-6">

        <!-- BUTTON -->
        <div class="mb-4">
            <a href="{{ route('admin.products.create') }}"
   class="inline-flex items-center gap-2
          bg-gradient-to-r from-pink-500 to-pink-600
          text-white px-5 py-3 rounded-2xl
          font-semibold shadow-md
          hover:shadow-lg hover:scale-105 transition">

    <i data-lucide="circle-plus" class="w-5 h-5"></i>

    Tambah Kategori

</a>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow overflow-hidden border border-gray-200">

            <table class="w-full border-collapse">

                <!-- HEADER -->
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-4 text-center w-20 border-b">
                            No
                        </th>

                        <th class="p-4 text-left border-b">
                            Nama
                        </th>

                        <th class="p-4 text-left border-b">
                            Deskripsi
                        </th>

                        <th class="p-4 text-center w-52 border-b">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody>

                    @forelse($categories as $key => $cat)

                    <tr class="hover:bg-pink-50 transition">

                        <!-- NO -->
                        <td class="p-4 text-center border-b">
                            {{ $key + 1 }}
                        </td>

                        <!-- NAMA -->
                        <td class="p-4 border-b font-semibold text-gray-700">
                            {{ $cat->name }}
                        </td>

                        <!-- DESKRIPSI -->
                        <td class="p-4 border-b text-gray-500">
                            {{ $cat->description ?? '-' }}
                        </td>

                        <!-- AKSI -->
                        <td class="p-4 border-b">

                            <div class="flex justify-center gap-2">

                                <!-- EDIT -->
                                <a href="{{ route('admin.categories.edit', $cat->id) }}"
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg transition">
                                    Edit
                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">
                            Belum ada kategori
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</x-app-layout>