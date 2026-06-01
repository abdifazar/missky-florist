@php
    $activeClass = 'bg-white/20 text-white px-3 py-2 rounded-xl shadow-md';
    $normalClass = 'text-white hover:bg-white/10 px-3 py-2 rounded-xl transition';
@endphp

<nav x-data="{ open: false }"
     class="bg-gradient-to-r from-pink-500 via-pink-400 to-pink-300 shadow-xl border-b border-pink-200 relative z-40">

    {{-- HEADER --}}
    <div class="px-6">

        <div class="flex justify-between items-center h-16">

            {{-- LEFT --}}
<div class="flex items-center gap-3">

    {{-- HAMBURGER HANYA USER MOBILE --}}
    @if(Auth::check() && Auth::user()->role === 'user')
        <button
            @click="open = ! open"
            class="sm:hidden text-white p-2 rounded-xl hover:bg-white/20 transition">

            <i data-lucide="menu" class="w-6 h-6"></i>

        </button>
    @endif

    {{-- LOGO HANYA USER --}}
    @if(Auth::check() && Auth::user()->role === 'user')

        <a href="{{ route('home') }}"
           class="flex items-center gap-3">

            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo"
                 class="w-10 h-10 object-contain">

            <span class="font-black text-2xl text-white tracking-wide">
                Missky Florist
            </span>

        </a>

    @endif

</div>

            {{-- MENU DESKTOP KHUSUS USER --}}
@if(Auth::check() && Auth::user()->role === 'user')

<div class="hidden sm:flex items-center space-x-8 text-white text-sm font-semibold">

    <a href="{{ route('home') }}"
   class="flex items-center gap-2
   {{ request()->routeIs('home') ? $activeClass : $normalClass }}">

    <i data-lucide="house"></i>
    <span>Beranda</span>

</a>

    <a href="{{ route('products.index') }}"
   class="flex items-center gap-2
   {{ request()->routeIs('products.*') ? $activeClass : $normalClass }}">

    <i data-lucide="store"></i>
    <span>Katalog</span>

</a>

@auth

    <a href="{{ route('cart.index') }}"
   class="relative flex items-center gap-2
   {{ request()->routeIs('cart.*') ? $activeClass : $normalClass }}">

    <i data-lucide="shopping-cart"></i>
    <span>Keranjang</span>

    @if($cartCount > 0)
        <span
            class="absolute -top-2 -right-4
                   bg-red-500 text-white text-[10px]
                   min-w-[20px] h-5 rounded-full
                   flex items-center justify-center font-bold">
            {{ $cartCount }}
        </span>
    @endif

</a>

    <a href="{{ route('orders.checkout') }}"
   class="flex items-center gap-2
   {{ request()->routeIs('orders.checkout') ? $activeClass : $normalClass }}">

    <i data-lucide="credit-card"></i>
    <span>Checkout</span>

</a>

    <a href="{{ route('pelanggan.orders') }}"
   class="flex items-center gap-2
   {{ request()->routeIs('pelanggan.orders') ? $activeClass : $normalClass }}">

    <i data-lucide="package"></i>
    <span>Pesanan Saya</span>

</a>

@php

$unreadMessages = \App\Models\Chat::where(
        'user_id',
        auth()->id()
    )
    ->where('is_read_user', 0)
    ->count();

@endphp
    
<a href="{{ route('chat.list') }}"
   class="relative flex items-center gap-2 text-white hover:text-pink-100">

    <i data-lucide="message-circle"></i>

    <span>Chat</span>

    @if($unreadMessages > 0)
        <span
            class="absolute -top-2 -right-3
                   bg-red-500 text-white
                   text-xs px-1.5 py-0.5
                   rounded-full
                   font-bold">
            {{ $unreadMessages }}
        </span>
    @endif

</a>

@endauth

</div>

@endif


            {{-- USER DESKTOP --}}
            <div class="hidden sm:flex items-center">

   @auth

        <x-dropdown align="right" width="48">

            <x-slot name="trigger">

                <button
                    class="flex items-center gap-3 bg-white/20 hover:bg-white/30 px-4 py-2 rounded-2xl">

                    <div
                        class="w-9 h-9 bg-white rounded-full flex items-center justify-center text-pink-500 font-bold">

                        {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                    </div>

                    <span class="text-white font-semibold">
                        {{ Auth::user()->name }}
                    </span>

                    <i data-lucide="chevron-down"
                       class="w-4 h-4 text-white"></i>

                </button>

            </x-slot>

            <x-slot name="content">

                <x-dropdown-link :href="route('profile.edit')">
                    Profile
                </x-dropdown-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-dropdown-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">

                        Logout

                    </x-dropdown-link>

                </form>

            </x-slot>

        </x-dropdown>

    @else

        <div class="flex items-center gap-3">

            <a href="{{ route('login') }}"
               class="bg-white text-pink-500 px-4 py-2 rounded-xl font-semibold">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="bg-pink-600 text-white px-4 py-2 rounded-xl font-semibold">
                Daftar
            </a>

        </div>

    @endauth

</div>

   {{-- MOBILE MENU --}}
@if(Auth::check() && Auth::user()->role === 'user')

<div x-show="open"
     x-transition
     class="sm:hidden bg-gradient-to-b from-pink-500 via-pink-400 to-pink-300">

    <div class="p-5 space-y-2 text-white">

        <div class="border-b border-white/20 pb-3">

            <p class="font-bold">
                {{ Auth::user()->name }}
            </p>

            <p class="text-sm text-pink-100">
                Pelanggan
            </p>

        </div>

        <a href="{{ route('home') }}"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
            <i data-lucide="house"></i>
            Beranda
        </a>

        <a href="{{ route('products.index') }}"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
            <i data-lucide="store"></i>
            Katalog
        </a>

        <a href="{{ route('cart.index') }}"
   class="flex items-center justify-between p-3 rounded-xl hover:bg-white hover:text-pink-500">

    <div class="flex items-center gap-3">
        <i data-lucide="shopping-cart"></i>
        Keranjang
    </div>

    @if($cartCount > 0)
        <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">

            {{ $cartCount }}

        </span>
    @endif

</a>

        <a href="{{ route('orders.checkout') }}"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
            <i data-lucide="credit-card"></i>
            Checkout
        </a>

        <a href="{{ route('pelanggan.orders') }}"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
            <i data-lucide="package"></i>
            Pesanan Saya
        </a>

       

        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
            <i data-lucide="user"></i>
            Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="w-full flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-red-500">

                <i data-lucide="log-out"></i>
                Logout

            </button>
        </form>

    </div>

</div>

@endif

</nav>
@if(session('success'))
<div
    x-data="{ show:true }"
    x-show="show"
    x-transition
    x-init="setTimeout(() => show=false,3000)"
    class="fixed top-24 right-5 z-50">

    <div
        class="bg-green-500 text-white px-5 py-3 rounded-2xl shadow-xl flex items-center gap-3">

        <i data-lucide="check-circle" class="w-5 h-5"></i>

        <span>
            {{ session('success') }}
        </span>

    </div>
</div>
@endif

@if(session('error'))
<div
    x-data="{ show:true }"
    x-show="show"
    x-transition
    x-init="setTimeout(() => show=false,3000)"
    class="fixed top-24 right-5 z-50">

    <div
        class="bg-red-500 text-white px-5 py-3 rounded-2xl shadow-xl flex items-center gap-3">

        <i data-lucide="alert-circle" class="w-5 h-5"></i>

        <span>
            {{ session('error') }}
        </span>

    </div>
</div>
@endif