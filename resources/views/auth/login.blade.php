<x-guest-layout>

<div class="w-full max-w-md bg-pink-50 shadow-2xl rounded-3xl p-8">

<div class="text-center mb-6">

<div class="w-full max-w-md p-8 pt-32">

    <div class="relative flex justify-center mb-6">

        <img src="{{ asset('images/logo.png') }}"
             alt="Logo Missky Florist"
             class="w-56 absolute -top-28 object-contain">

    </div>



<p class="text-gray-500 text-sm mt-1">
Silakan login untuk melanjutkan
</p>

</div>

<form method="POST" action="{{ route('login') }}" class="text-left">
@csrf

<div class="mb-4">

<x-input-label for="email" :value="__('Email')" />

<x-text-input
id="email"
class="block mt-1 w-full rounded-xl"
type="email"
name="email"
:value="old('email')"
required autofocus />

<x-input-error :messages="$errors->get('email')" class="mt-2" />

</div>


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


<div class="flex items-center justify-between mb-4">

<label class="flex items-center text-sm text-gray-600">

<input type="checkbox" name="remember" class="mr-2 rounded border-gray-300">

Remember me

</label>

@if (Route::has('password.request'))
<a href="{{ route('password.request') }}" class="text-sm text-pink-500 hover:underline">
Forgot password?
</a>
@endif

</div>


<button
type="submit"
class="w-full bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 rounded-xl transition">

Login

</button>

</form>


<!-- REGISTER LINK -->
<div class="text-center mt-6 text-sm text-gray-600">

Belum punya akun?

<a href="{{ route('register') }}" class="text-pink-600 font-semibold hover:underline">
Daftar sekarang
</a>

</div>


</div>

</div>

</x-guest-layout>