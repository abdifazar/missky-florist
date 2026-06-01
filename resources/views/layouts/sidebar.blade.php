<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Missky Florist</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#fff7fb]">

<div x-data="{ sidebarOpen:false }" class="flex h-screen overflow-hidden">

    {{-- ================= SIDEBAR ================= --}}
    @auth

    @if(Auth::user()->role !== 'user')

    <aside class="w-72 bg-gradient-to-b from-pink-500 via-pink-400 to-pink-300 text-white shadow-2xl hidden md:flex flex-col relative overflow-hidden">

        {{-- EFFECT --}}
        <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-52 h-52 bg-pink-100/20 rounded-full blur-3xl"></div>

        {{-- HEADER --}}
        <div class="relative z-10 p-4 border-b border-white/10">

            <div class="flex flex-col items-center text-center">

                {{-- LOGO --}}
                <div class="bg-white/20 backdrop-blur-lg p-1 rounded-3xl shadow-lg border border-white/20">

                    <img src="{{ asset('images/logo.png') }}"
                         alt="Logo"
                         class="w-15 h-18 object-contain">

                </div>

                {{-- TITLE --}}
                <h1 class="text-3xl font-extrabold mt-5 tracking-wide">
                    Missky Florist
                </h1>

                {{-- ROLE --}}
                <div class="mt-3 px-4 py-1 rounded-full bg-white/20 backdrop-blur-md border border-white/10">

                    <p class="text-sm font-semibold tracking-wide">
                        {{ ucfirst(Auth::user()->role) }}
                    </p>

                </div>

            </div>

        </div>


        {{-- ================= MENU ================= --}}
        <nav class="relative z-10 flex-1 px-5 py-6 space-y-2 overflow-y-auto">

            {{-- ================= ADMIN ================= --}}
            @if(Auth::user()->role === 'admin')

            <p class="text-xs uppercase tracking-[3px] text-pink-100 mb-4 ml-3 font-semibold">
                Panel Admin
            </p>


            {{-- DASHBOARD --}}
            <a href="{{ route('admin.dashboard') }}"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300

               {{ request()->routeIs('admin.dashboard')
                    ? 'bg-white text-pink-500 shadow-xl'
                    : 'text-white hover:bg-white hover:text-pink-500' }}">

                <div class="p-2 rounded-xl

                {{ request()->routeIs('admin.dashboard')
                    ? 'bg-pink-100'
                    : 'bg-white/10 group-hover:bg-pink-100' }}">

                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>

                </div>

                <span class="font-semibold text-[15px]">
                    Dashboard
                </span>

                @if(request()->routeIs('admin.dashboard'))
                    <div class="ml-auto w-2 h-2 bg-pink-500 rounded-full"></div>
                @endif

            </a>


            {{-- PRODUK --}}
            <a href="{{ route('admin.products.index') }}"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300

               {{ request()->routeIs('admin.products.*')
                    ? 'bg-white text-pink-500 shadow-xl'
                    : 'text-white hover:bg-white hover:text-pink-500' }}">

                <div class="p-2 rounded-xl

                {{ request()->routeIs('admin.products.*')
                    ? 'bg-pink-100'
                    : 'bg-white/10 group-hover:bg-pink-100' }}">

                    <i data-lucide="flower-2" class="w-5 h-5"></i>

                </div>

                <span class="font-semibold text-[15px]">
                    Produk
                </span>

                @if(request()->routeIs('admin.products.*'))
                    <div class="ml-auto w-2 h-2 bg-pink-500 rounded-full"></div>
                @endif

            </a>


            {{-- KATEGORI --}}
            <a href="{{ route('admin.categories.index') }}"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300

               {{ request()->routeIs('admin.categories.*')
                    ? 'bg-white text-pink-500 shadow-xl'
                    : 'text-white hover:bg-white hover:text-pink-500' }}">

                <div class="p-2 rounded-xl

                {{ request()->routeIs('admin.categories.*')
                    ? 'bg-pink-100'
                    : 'bg-white/10 group-hover:bg-pink-100' }}">

                    <i data-lucide="tags" class="w-5 h-5"></i>

                </div>

                <span class="font-semibold text-[15px]">
                    Kategori
                </span>

                @if(request()->routeIs('admin.categories.*'))
                    <div class="ml-auto w-2 h-2 bg-pink-500 rounded-full"></div>
                @endif

            </a>


            {{-- USERS --}}
            <a href="{{ route('admin.users.index') }}"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300

               {{ request()->routeIs('admin.users.*')
                    ? 'bg-white text-pink-500 shadow-xl'
                    : 'text-white hover:bg-white hover:text-pink-500' }}">

                <div class="p-2 rounded-xl

                {{ request()->routeIs('admin.users.*')
                    ? 'bg-pink-100'
                    : 'bg-white/10 group-hover:bg-pink-100' }}">

                    <i data-lucide="users" class="w-5 h-5"></i>

                </div>

                <span class="font-semibold text-[15px]">
                    Users
                </span>

                @if(request()->routeIs('admin.users.*'))
                    <div class="ml-auto w-2 h-2 bg-pink-500 rounded-full"></div>
                @endif

            </a>


            {{-- PEMBAYARAN --}}
            <a href="{{ route('admin.payments.index') }}"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300

               {{ request()->routeIs('admin.payments.*')
                    ? 'bg-white text-pink-500 shadow-xl'
                    : 'text-white hover:bg-white hover:text-pink-500' }}">

                <div class="p-2 rounded-xl

                {{ request()->routeIs('admin.payments.*')
                    ? 'bg-pink-100'
                    : 'bg-white/10 group-hover:bg-pink-100' }}">

                    <i data-lucide="wallet" class="w-5 h-5"></i>

                </div>

                <span class="font-semibold text-[15px]">
                    Pembayaran
                </span>

                @if(request()->routeIs('admin.payments.*'))
                    <div class="ml-auto w-2 h-2 bg-pink-500 rounded-full"></div>
                @endif

            </a>


            {{-- LAPORAN --}}
            <a href="{{ route('admin.laporan') }}"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300

               {{ request()->routeIs('admin.laporan')
                    ? 'bg-white text-pink-500 shadow-xl'
                    : 'text-white hover:bg-white hover:text-pink-500' }}">

                <div class="p-2 rounded-xl

                {{ request()->routeIs('admin.laporan')
                    ? 'bg-pink-100'
                    : 'bg-white/10 group-hover:bg-pink-100' }}">

                    <i data-lucide="file-text" class="w-5 h-5"></i>

                </div>

                <span class="font-semibold text-[15px]">
                    Laporan
                </span>

                @if(request()->routeIs('admin.laporan'))
                    <div class="ml-auto w-2 h-2 bg-pink-500 rounded-full"></div>
                @endif

            </a>

            @endif


            {{-- ================= KARYAWAN ================= --}}
            @if(Auth::user()->role === 'karyawan')

            <p class="text-xs uppercase tracking-[3px] text-pink-100 mb-4 ml-3 mt-6 font-semibold">
                Panel Karyawan
            </p>


            {{-- DASHBOARD --}}
            <a href="{{ route('karyawan.dashboard') }}"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300

               {{ request()->routeIs('karyawan.dashboard')
                    ? 'bg-white text-pink-500 shadow-xl'
                    : 'text-white hover:bg-white hover:text-pink-500' }}">

                <div class="p-2 rounded-xl

                {{ request()->routeIs('karyawan.dashboard')
                    ? 'bg-pink-100'
                    : 'bg-white/10 group-hover:bg-pink-100' }}">

                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>

                </div>

                <span class="font-semibold text-[15px]">
                    Dashboard
                </span>

                @if(request()->routeIs('karyawan.dashboard'))
                    <div class="ml-auto w-2 h-2 bg-pink-500 rounded-full"></div>
                @endif

            </a>


            {{-- PESANAN --}}
            <a href="{{ route('karyawan.orders') }}"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300

               {{ request()->routeIs('karyawan.orders')
                    ? 'bg-white text-pink-500 shadow-xl'
                    : 'text-white hover:bg-white hover:text-pink-500' }}">

                <div class="p-2 rounded-xl

                {{ request()->routeIs('karyawan.orders')
                    ? 'bg-pink-100'
                    : 'bg-white/10 group-hover:bg-pink-100' }}">

                    <i data-lucide="package-check" class="w-5 h-5"></i>

                </div>

                <span class="font-semibold text-[15px]">
                    Daftar Pesanan
                </span>

                @if(request()->routeIs('karyawan.orders'))
                    <div class="ml-auto w-2 h-2 bg-pink-500 rounded-full"></div>
                @endif

            </a>

            {{-- CHAT PELANGGAN --}}
<a href="{{ route('karyawan.chat') }}"
   class="group flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300

   {{ request()->routeIs('karyawan.chat*')
        ? 'bg-white text-pink-500 shadow-xl'
        : 'text-white hover:bg-white hover:text-pink-500' }}">

    <div class="p-2 rounded-xl

    {{ request()->routeIs('karyawan.chat*')
        ? 'bg-pink-100'
        : 'bg-white/10 group-hover:bg-pink-100' }}">

        <i data-lucide="messages-square" class="w-5 h-5"></i>

    </div>

    <span class="font-semibold text-[15px]">
        Chat Pelanggan
    </span>

    {{-- Badge jumlah chat belum dibaca --}}
    @if(isset($unreadChats) && $unreadChats > 0)

        <span
            class="ml-auto min-w-[22px] h-[22px]
                   bg-red-500 text-white text-xs
                   flex items-center justify-center
                   rounded-full font-bold">

            {{ $unreadChats }}

        </span>

    @elseif(request()->routeIs('karyawan.chat*'))

        <div class="ml-auto w-2 h-2 bg-pink-500 rounded-full"></div>

    @endif

</a>

{{-- RIWAYAT PESANAN --}}
<a href="{{ route('karyawan.riwayat') }}"
   class="group flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300

   {{ request()->routeIs('karyawan.riwayat')
        ? 'bg-white text-pink-500 shadow-xl'
        : 'text-white hover:bg-white hover:text-pink-500' }}">

    <div class="p-2 rounded-xl

    {{ request()->routeIs('karyawan.riwayat')
        ? 'bg-pink-100'
        : 'bg-white/10 group-hover:bg-pink-100' }}">

        <i data-lucide="history" class="w-5 h-5"></i>

    </div>

    <span class="font-semibold text-[15px]">
        Riwayat Pesanan
    </span>

    @if(request()->routeIs('karyawan.riwayat'))
        <div class="ml-auto w-2 h-2 bg-pink-500 rounded-full"></div>
    @endif

</a>

            @endif

        </nav>


        {{-- ================= FOOTER ================= --}}
        <div class="relative z-10 p-5 border-t border-white/10">

            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-4 text-center border border-white/10">

                <p class="text-sm font-semibold">
                    Missky Florist
                </p>

                <p class="text-xs text-pink-100 mt-1">
                    Premium Dashboard Panel
                </p>

            </div>

        </div>

    </aside>

    @endif

    @endauth

{{-- ================= MOBILE SIDEBAR BUTTON ================= --}}
@auth
@if(Auth::user()->role !== 'user')

<div class="fixed top-4 left-4 z-50 md:hidden">

    <button
        @click="sidebarOpen = true"
        class="bg-pink-500 text-white p-3 rounded-xl shadow-lg">

        <i data-lucide="menu" class="w-6 h-6"></i>

    </button>

</div>

@endif
@endauth

{{-- ================= MOBILE SIDEBAR BUTTON ================= --}}
@auth
@if(Auth::user()->role !== 'user')

<button
    @click="sidebarOpen = true"
    class="fixed top-4 left-4 z-50 md:hidden
           bg-pink-500 text-white
           p-3 rounded-xl shadow-lg">

    <i data-lucide="menu" class="w-6 h-6"></i>

</button>

{{-- OVERLAY --}}
<div
    x-show="sidebarOpen"
    x-transition
    @click="sidebarOpen = false"
    class="fixed inset-0 bg-black/50 z-40 md:hidden"
    style="display:none;">
</div>

{{-- MOBILE SIDEBAR --}}
<aside
    x-show="sidebarOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    class="fixed top-0 left-0 h-full w-72
           bg-gradient-to-b
           from-pink-500
           via-pink-400
           to-pink-300
           text-white
           z-50
           overflow-y-auto
           md:hidden"
    style="display:none;">

    {{-- HEADER --}}
    <div class="p-5 border-b border-white/20">

        <div class="flex justify-between items-center">

            <div>

                <h2 class="font-bold text-xl">
                    Missky Florist
                </h2>

                <p class="text-sm text-pink-100">
                    {{ ucfirst(Auth::user()->role) }}
                </p>

            </div>

            <button
                @click="sidebarOpen = false"
                class="p-2 rounded-lg hover:bg-white/20">

                <i data-lucide="x"></i>

            </button>

        </div>

    </div>

    {{-- MENU --}}
    <div class="p-4 space-y-2">

        @if(Auth::user()->role === 'admin')

<a href="{{ route('admin.dashboard') }}"
   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
    <i data-lucide="layout-dashboard"></i>
    Dashboard
</a>

<a href="{{ route('admin.products.index') }}"
   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
    <i data-lucide="flower-2"></i>
    Produk
</a>

<a href="{{ route('admin.categories.index') }}"
   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
    <i data-lucide="tags"></i>
    Kategori
</a>

<a href="{{ route('admin.users.index') }}"
   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
    <i data-lucide="users"></i>
    Users
</a>

<a href="{{ route('admin.payments.index') }}"
   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
    <i data-lucide="wallet"></i>
    Pembayaran
</a>

<a href="{{ route('admin.laporan') }}"
   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
    <i data-lucide="file-text"></i>
    Laporan
</a>

@endif

@if(Auth::user()->role === 'karyawan')

<a href="{{ route('karyawan.dashboard') }}"
   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
    <i data-lucide="layout-dashboard"></i>
    Dashboard
</a>

<a href="{{ route('karyawan.orders') }}"
   class="flex items-center gap-3 p-3 rounded-xl hover:bg-white hover:text-pink-500">
    <i data-lucide="package-check"></i>
    Daftar Pesanan
</a>

@endif

<form method="POST" action="{{ route('logout') }}">
    @csrf

    <button
        type="submit"
        class="w-full mt-4 flex items-center gap-3
               p-3 rounded-xl
               hover:bg-white
               hover:text-red-500">

        <i data-lucide="log-out"></i>

        Logout

    </button>
</form>

</div>

</aside>

@endif
@endauth
    {{-- ================= MAIN CONTENT ================= --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- NAVBAR --}}
        @include('layouts.navigation')

        {{-- CONTENT --}}
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#fff7fb] p-6">

            {{ $slot }}

        </main>

    </div>

</div>


{{-- LUCIDE ICON --}}
<script src="https://unpkg.com/lucide@latest"></script>

<script>
    lucide.createIcons();
</script>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>
</html>