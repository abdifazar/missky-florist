<x-guest-layout>

<div class="w-full max-w-md bg-white/80 backdrop-blur-lg shadow-2xl rounded-3xl p-8">

<div class="text-center mb-6">

<div class="w-full max-w-md p-8 pt-32">

    <div class="relative flex justify-center mb-6">

        <img src="{{ asset('images/logo.png') }}"
             alt="Logo Missky Florist"
             class="w-56 absolute -top-28 object-contain">

    </div>

<p class="text-gray-500 text-sm mt-1">
buat akun untuk melanjutkan
</p>

</div>

<form method="POST" action="{{ route('register') }}" class="text-left">
@csrf

<!-- Name -->
<div class="mb-4">
<x-input-label for="name" :value="__('Nama')" />

<x-text-input
id="name"
class="block mt-1 w-full rounded-xl"
type="text"
name="name"
:value="old('name')"
required autofocus />

<x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<!-- Email -->
<div class="mb-4">
<x-input-label for="email" :value="__('Email')" />

<x-text-input
id="email"
class="block mt-1 w-full rounded-xl"
type="email"
name="email"
:value="old('email')"
required />

<x-input-error :messages="$errors->get('email')" class="mt-2" />
</div>

<!-- Password -->
<div class="mb-4">
<x-input-label for="password" :value="__('Password')" />

<x-text-input
id="password"
class="block mt-1 w-full rounded-xl"
type="password"
name="password"
required />

<x-input-error :messages="$errors->get('password')" class="mt-2" />
</div>

<!-- Confirm Password -->
<div class="mb-4">
<x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />

<x-text-input
id="password_confirmation"
class="block mt-1 w-full rounded-xl"
type="password"
name="password_confirmation"
required />

<x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
</div>

<button
type="submit"
class="w-full bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 rounded-xl transition">

Daftar

</button>

</form>

<div class="text-center mt-6 text-sm text-gray-600">

Sudah punya akun?

<a href="{{ route('login') }}" class="text-pink-600 font-semibold hover:underline">
Login sekarang
</a>

</div>

</div>

</div>

</x-guest-layout>