<x-app-layout>

<x-slot name="header">
    <div class="flex justify-between items-center">

        <div>
            <h2 class="text-2xl font-extrabold text-gray-800">
                Dashboard Admin
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Kelola seluruh data Missky Florist 🌸
            </p>
        </div>

        <div class="bg-white shadow-md border border-pink-100 px-4 py-2 rounded-2xl">
            <p class="text-sm text-gray-500">
                {{ now()->format('d F Y') }}
            </p>
        </div>

    </div>
</x-slot>

<div class="py-6">

<div class="max-w-7xl mx-auto px-4 space-y-6">

    {{-- WELCOME --}}
    <div class="relative overflow-hidden bg-gradient-to-r from-pink-500 via-pink-400 to-pink-300 rounded-3xl p-8 shadow-2xl">

        <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>

        <div class="absolute bottom-0 left-0 w-60 h-60 bg-pink-300/10 rounded-full blur-3xl"></div>

        <div class="relative z-10 flex justify-between items-center">

            <div class="flex items-center gap-4">

                <div class="bg-white/20 backdrop-blur-md p-4 rounded-2xl border border-white/20">
                    <i data-lucide="flower-2" class="w-8 h-8 text-white"></i>
                </div>

                <div>

                    <div class="flex items-center gap-3">

    <h1 class="text-4xl font-extrabold text-white">

        Selamat Datang, {{ Auth::user()->name }}

    </h1>

    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">

        <i data-lucide="hand" class="w-5 h-5 text-white"></i>

    </div>

</div>

                    <p class="text-white/90 mt-2">
    Statistik & laporan bulan {{ now()->translatedFormat('F Y') }}
</p>

                </div>

            </div>

            <div class="bg-white/15 backdrop-blur-xl px-6 py-3 rounded-2xl border border-white/20 shadow-lg">
                <p class="text-white font-semibold tracking-wide">
                    ADMIN PANEL
                </p>
            </div>

        </div>

    </div>

    {{-- CARD STATISTIK --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        {{-- PRODUK --}}
        <div class="bg-white rounded-3xl p-6 shadow-lg border border-pink-100">

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Total Produk
                    </p>

                    <h2 class="text-4xl font-black text-pink-500 mt-2">
                        {{ $totalProduk }}
                    </h2>

                </div>

                <div class="bg-pink-100 p-4 rounded-2xl">
                    <i data-lucide="flower-2" class="w-7 h-7 text-pink-500"></i>
                </div>

            </div>

        </div>

        {{-- USER --}}
        <div class="bg-white rounded-3xl p-6 shadow-lg border border-blue-100">

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Total User
                    </p>

                    <h2 class="text-4xl font-black text-blue-500 mt-2">
                        {{ $totalUser }}
                    </h2>

                </div>

                <div class="bg-blue-100 p-4 rounded-2xl">
                    <i data-lucide="users" class="w-7 h-7 text-blue-500"></i>
                </div>

            </div>

        </div>

        {{-- ORDER --}}
        <div class="bg-white rounded-3xl p-6 shadow-lg border border-purple-100">

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Order Bulan Ini
                    </p>

                    <h2 class="text-4xl font-black text-purple-500 mt-2">
                        {{ $totalOrder }}
                    </h2>

                </div>

                <div class="bg-purple-100 p-4 rounded-2xl">
                    <i data-lucide="package" class="w-7 h-7 text-purple-500"></i>
                </div>

            </div>

        </div>

        {{-- PENDAPATAN --}}
        <div class="bg-white rounded-3xl p-6 shadow-lg border border-green-100">

            <div class="flex justify-between items-center">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Pendapatan Bulan Ini
                    </p>

                    <h2 class="text-3xl font-black text-green-500 mt-2">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h2>

                </div>

                <div class="bg-green-100 p-4 rounded-2xl">
                    <i data-lucide="wallet" class="w-7 h-7 text-green-500"></i>
                </div>

            </div>

        </div>

    </div>

    {{-- CONTENT --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- GRAFIK --}}
        <div class="xl:col-span-2 bg-white rounded-3xl p-6 shadow-lg border border-gray-100">

            <div class="flex items-center gap-3 mb-6">

                <div class="bg-blue-100 p-3 rounded-2xl">
                    <i data-lucide="bar-chart-3" class="w-6 h-6 text-blue-500"></i>
                </div>

                <div>

                    <h3 class="font-bold text-xl text-gray-800">
                        Statistik Penjualan
                    </h3>

                    <p class="text-sm text-gray-500">
                        Statistik order bulan {{ now()->translatedFormat('F Y') }}
                    </p>

                </div>

            </div>

            <div class="bg-pink-50 rounded-2xl border border-pink-100 p-6">

                <div class="flex items-center gap-3 mb-6">

                    <div class="bg-white p-4 rounded-2xl shadow">
                        <i data-lucide="line-chart" class="w-8 h-8 text-pink-500"></i>
                    </div>

                    <div>

                        <h4 class="font-bold text-lg text-gray-800">
                            Grafik Order Harian
                        </h4>

                        <p class="text-sm text-gray-500">
                            Grafik order harian bulan ini
                        </p>

                    </div>

                </div>

                <div class="w-full h-[320px]">
                    <canvas id="salesChart"></canvas>
                </div>

            </div>

        </div>

        {{-- AKSI CEPAT --}}
        <div class="bg-white rounded-3xl p-6 shadow-lg border border-gray-100">

            <div class="flex items-center gap-3 mb-6">

                <div class="bg-yellow-100 p-3 rounded-2xl">
                    <i data-lucide="zap" class="w-6 h-6 text-yellow-500"></i>
                </div>

                <div>

                    <h3 class="font-bold text-xl text-gray-800">
                        Aksi Cepat
                    </h3>

                    <p class="text-sm text-gray-500">
                        Menu admin utama
                    </p>

                </div>

            </div>

            <div class="space-y-4">

                <a href="{{ route('admin.products.create') }}"
                   class="flex items-center justify-center gap-3 bg-gradient-to-r from-pink-500 to-pink-400 text-white py-4 rounded-2xl shadow-lg font-semibold">

                    <i data-lucide="plus-circle" class="w-5 h-5"></i>

                    <span>Tambah Produk</span>

                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center justify-center gap-3 bg-gradient-to-r from-blue-500 to-blue-400 text-white py-4 rounded-2xl shadow-lg font-semibold">

                    <i data-lucide="package-search" class="w-5 h-5"></i>

                    <span>Kelola Produk</span>

                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center justify-center gap-3 bg-gradient-to-r from-purple-500 to-fuchsia-500 text-white py-4 rounded-2xl shadow-lg font-semibold">

                    <i data-lucide="users-round" class="w-5 h-5"></i>

                    <span>Kelola User</span>

                </a>

                <a href="{{ route('admin.laporan') }}"
                   class="flex items-center justify-center gap-3 bg-gradient-to-r from-green-500 to-emerald-400 text-white py-4 rounded-2xl shadow-lg font-semibold">

                    <i data-lucide="file-text" class="w-5 h-5"></i>

                    <span>Laporan Bulanan</span>

                </a>

            </div>

        </div>

    </div>

</div>

</div>

{{-- LUCIDE --}}
<script src="https://unpkg.com/lucide@latest"></script>

<script>
    lucide.createIcons();
</script>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('salesChart');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: @json($labels),

        datasets: [{

            label: 'Jumlah Order',

            data: @json($data),

            borderColor: '#ec4899',

            backgroundColor: 'rgba(236,72,153,0.15)',

            fill: true,

            tension: 0.4,

            borderWidth: 4,

            pointRadius: 5,

            pointBackgroundColor: '#ec4899'

        }]
    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        scales: {

            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }

        }

    }

});

</script>


</x-app-layout>