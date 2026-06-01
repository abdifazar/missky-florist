<x-app-layout>

<x-slot name="header">
    <h2 class="font-bold text-2xl text-gray-800">
        Tambah User
    </h2>
</x-slot>

<div class="p-6">

    <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-lg border border-gray-200 p-8">

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
            @csrf

            {{-- NAMA --}}
            <div>
                <label class="block font-semibold text-gray-700 mb-2">
                    Nama Lengkap
                </label>

                <input type="text"
                       name="name"
                       placeholder="Contoh: Abdi Rivalda"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                       required>

                <p class="text-sm text-gray-500 mt-1">
                    Masukkan nama lengkap pengguna.
                </p>
            </div>

            {{-- EMAIL --}}
            <div>
                <label class="block font-semibold text-gray-700 mb-2">
                    Email
                </label>

                <input type="email"
                       name="email"
                       placeholder="contoh@gmail.com"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                       required>

                <p class="text-sm text-gray-500 mt-1">
                    Gunakan email aktif untuk login.
                </p>
            </div>

            {{-- PASSWORD --}}
            <div>
                <label class="block font-semibold text-gray-700 mb-2">
                    Password
                </label>

                <div class="relative">

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Minimal 8 karakter"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 pr-12 focus:ring-2 focus:ring-pink-400 focus:border-pink-400"
                           required>

                    {{-- BUTTON MATA --}}
                    <button type="button"
                            onclick="togglePassword()"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-pink-500">

                        👁️

                    </button>

                </div>

                <p class="text-sm text-gray-500 mt-1">
                    Password digunakan untuk masuk ke sistem.
                </p>
            </div>

            {{-- ROLE --}}
            <div>
                <label class="block font-semibold text-gray-700 mb-2">
                    Role User
                </label>

                <select name="role"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400">

                    <option value="admin">
                        Admin
                    </option>

                    <option value="karyawan">
                        Karyawan
                    </option>

                    <option value="user">
                        Pelanggan
                    </option>

                </select>

                <p class="text-sm text-gray-500 mt-1">
                    Pilih hak akses pengguna.
                </p>
            </div>

            {{-- BUTTON --}}
            <div class="pt-4">

                <button class="w-full bg-pink-500 hover:bg-pink-600 text-white font-semibold py-3 rounded-xl transition duration-300 shadow-md">
                    Simpan User
                </button>

            </div>

        </form>

    </div>

</div>

{{-- SCRIPT SHOW PASSWORD --}}
<script>
function togglePassword() {

    const password = document.getElementById('password');

    if (password.type === 'password') {
        password.type = 'text';
    } else {
        password.type = 'password';
    }

}
</script>

</x-app-layout>