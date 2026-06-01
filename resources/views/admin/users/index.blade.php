<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-xl">
            👥 Manajemen Users
        </h2>
    </x-slot>

    <div class="p-6">

        {{-- NOTIF --}}
        @if(session('success'))
        <div class="bg-green-100 text-green-700 border border-green-300 p-4 rounded-xl mb-4">
            {{ session('success') }}
        </div>
        @endif

        {{-- BUTTON --}}
        <div class="mb-4">
            <a href="{{ route('admin.products.create') }}"
   class="inline-flex items-center gap-2
          bg-gradient-to-r from-pink-500 to-pink-600
          text-white px-5 py-3 rounded-2xl
          font-semibold shadow-md
          hover:shadow-lg hover:scale-105 transition">

    <i data-lucide="user" class="w-5 h-5"></i>

    Tambah User

</a>
        </div>

        {{-- TABLE --}}
        <div class="bg-white rounded-2xl shadow overflow-hidden border border-gray-200">

            <table class="w-full border-collapse">

                {{-- HEADER --}}
                <thead class="bg-pink-100">
                    <tr>

                        <th class="p-4 text-left border-b">
                            Nama
                        </th>

                        <th class="p-4 text-left border-b">
                            Email
                        </th>

                        <th class="p-4 text-center border-b w-32">
                            Role
                        </th>

                        <th class="p-4 text-center border-b w-52">
                            Aksi
                        </th>

                    </tr>
                </thead>

                {{-- BODY --}}
                <tbody>

                    @forelse($users as $user)

                    <tr class="hover:bg-pink-50 transition">

                        {{-- NAMA --}}
                        <td class="p-4 border-b font-semibold text-gray-700">
                            {{ $user->name }}
                        </td>

                        {{-- EMAIL --}}
                        <td class="p-4 border-b text-gray-600">
                            {{ $user->email }}
                        </td>

                        {{-- ROLE --}}
                        <td class="p-4 border-b text-center">

                            @if($user->role == 'admin')
                                <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm font-semibold">
                                    Admin
                                </span>

                            @elseif($user->role == 'karyawan')
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                                    Karyawan
                                </span>

                            @else
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                    User
                                </span>
                            @endif

                        </td>

                        {{-- AKSI --}}
                        <td class="p-4 border-b">

                            <div class="flex justify-center gap-2">

                                {{-- EDIT --}}
                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-lg transition">
                                    Edit
                                </a>

                                {{-- DELETE --}}
                                <form action="{{ route('admin.users.destroy', $user->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Yakin hapus user?')"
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
                            Belum ada user
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>