<x-app-layout>

<x-slot name="header">
    <div class="flex justify-between items-center">

        <div>
            <h2 class="text-2xl font-extrabold text-gray-800">
                Dashboard Karyawan
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Kelola pesanan pelanggan Missky Florist 🌸
            </p>
        </div>

        <div class="bg-white shadow-md border border-blue-100 px-4 py-2 rounded-2xl">
            <p class="text-sm text-gray-500">
                {{ now()->format('d F Y') }}
            </p>
        </div>

    </div>
</x-slot>


<div class="py-6">

<div class="max-w-7xl mx-auto px-4 space-y-6">


   {{-- ================= WELCOME ================= --}}
<div class="relative overflow-hidden
            bg-gradient-to-r
            from-pink-500
            via-pink-400
            to-pink-300
            rounded-3xl
            p-8
            shadow-xl">

    {{-- EFFECT --}}
    <div class="absolute -top-20 -right-20
                w-72 h-72
                bg-white/10
                rounded-full
                blur-3xl">
    </div>

    <div class="absolute -bottom-20 -left-20
                w-72 h-72
                bg-white/5
                rounded-full
                blur-3xl">
    </div>

    <div class="relative z-10 flex flex-col lg:flex-row justify-between items-center gap-6">

        {{-- LEFT --}}
        <div class="flex items-center gap-5">

            <div class="bg-white/20
                        backdrop-blur-md
                        p-5
                        rounded-3xl
                        border border-white/20">

                <i data-lucide="briefcase-business"
                   class="w-9 h-9 text-white">
                </i>

            </div>

            <div>

                <div class="flex items-center gap-3">

    <h1 class="text-4xl font-extrabold text-white">

        Halo, {{ Auth::user()->name }}

    </h1>

    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">

        <i data-lucide="hand" class="w-5 h-5 text-white"></i>

    </div>

</div>

                <p class="text-pink-50 text-base mt-2">

                    Pantau pesanan, balas chat pelanggan,
                    dan kelola aktivitas toko dengan mudah.

                </p>

            </div>

        </div>

        {{-- RIGHT --}}
        <div class="bg-white/15
                    backdrop-blur-lg
                    px-8 py-4
                    rounded-2xl
                    border border-white/20
                    shadow-lg">

            <div class="text-center">

                <p class="text-pink-100 text-xs uppercase tracking-widest">

                    Dashboard

                </p>

                <h3 class="text-white font-bold text-lg">

                    Panel Karyawan

                </h3>

            </div>

        </div>

    </div>

</div>

    {{-- ================= STATISTIK ================= --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

    {{-- PENDING --}}
    <div class="bg-white rounded-3xl p-6 shadow-lg border border-yellow-100 hover:shadow-xl transition">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-gray-500 text-sm font-medium">
                    Pesanan Pending
                </p>

                <h2 class="text-4xl font-black text-yellow-500 mt-2">
                    {{ $pending }}
                </h2>
            </div>

            <div class="bg-yellow-100 p-4 rounded-2xl">
                <i data-lucide="clock-3"
                   class="w-7 h-7 text-yellow-500"></i>
            </div>

        </div>

    </div>

    {{-- DIPROSES --}}
    <div class="bg-white rounded-3xl p-6 shadow-lg border border-blue-100 hover:shadow-xl transition">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-gray-500 text-sm font-medium">
                    Sedang Diproses
                </p>

                <h2 class="text-4xl font-black text-blue-500 mt-2">
                    {{ $diproses }}
                </h2>
            </div>

            <div class="bg-blue-100 p-4 rounded-2xl">
                <i data-lucide="package-search"
                   class="w-7 h-7 text-blue-500"></i>
            </div>

        </div>

    </div>

    {{-- SELESAI --}}
    <div class="bg-white rounded-3xl p-6 shadow-lg border border-green-100 hover:shadow-xl transition">

        <div class="flex justify-between items-center">

            <div>
                <p class="text-gray-500 text-sm font-medium">
                    Pesanan Selesai
                </p>

                <h2 class="text-4xl font-black text-green-500 mt-2">
                    {{ $selesai }}
                </h2>
            </div>

            <div class="bg-green-100 p-4 rounded-2xl">
                <i data-lucide="badge-check"
                   class="w-7 h-7 text-green-500"></i>
            </div>

        </div>

    </div>

    {{-- CHAT BARU --}}
    <div class="bg-white rounded-3xl p-6 shadow-lg border border-pink-100 hover:shadow-xl transition">

        <div class="flex justify-between items-center">

            <div>

                <p class="text-gray-500 text-sm font-medium">
                    Chat Baru
                </p>

                <h2 class="text-4xl font-black text-pink-500 mt-2">
                    {{ $chatBaru }}
                </h2>

            </div>

            <div class="bg-pink-100 p-4 rounded-2xl">

                <i data-lucide="message-circle"
                   class="w-7 h-7 text-pink-500"></i>

            </div>

        </div>

    </div>

</div>

    {{-- ================= MAIN CONTENT ================= --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">


        {{-- AKTIVITAS --}}
        <div class="xl:col-span-2 bg-white rounded-3xl p-6 shadow-lg border border-gray-100">

            <div class="flex items-center gap-3 mb-6">

                <div class="bg-pink-100 p-3 rounded-2xl">

                    <i data-lucide="activity" class="w-6 h-6 text-pink-500"></i>

                </div>

                <div>

                    <h3 class="font-bold text-xl text-gray-800">
                        Aktivitas Pesanan
                    </h3>

                    <p class="text-sm text-gray-500">
                        Monitoring aktivitas pesanan pelanggan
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
                Grafik Aktivitas Pesanan
            </h4>

            <p class="text-sm text-gray-500">
                Statistik pesanan bulan {{ now()->translatedFormat('F Y') }}
            </p>

        </div>

    </div>

    <div class="w-full h-[320px]">
        <canvas id="karyawanChart"></canvas>
    </div>

</div>

        </div>

        {{-- ================= CHAT TERBARU ================= --}}
<div class="bg-white rounded-3xl p-6 shadow-lg border border-gray-100 mt-6">

    <div class="flex items-center justify-between mb-6">

        <div class="flex items-center gap-3">

            <div class="bg-pink-100 p-3 rounded-2xl">

                <i data-lucide="message-circle"
                   class="w-6 h-6 text-pink-500"></i>

            </div>

            <div>

                <h3 class="font-bold text-xl text-gray-800">
                    Chat Pelanggan
                </h3>

                <p class="text-sm text-gray-500">
                    Pesan terbaru dari pelanggan
                </p>

            </div>

        </div>

        <a href="{{ route('karyawan.chat') }}"
           class="text-pink-500 font-semibold hover:text-pink-600">

            Lihat Semua →
        </a>

    </div>

    <div class="space-y-3">

        @forelse($chatTerbaru as $chat)

            <a href="{{ route('chat.show', $chat->id) }}"
               class="flex items-center gap-4 p-4 rounded-2xl border hover:bg-pink-50 transition">

                <div class="w-12 h-12 rounded-full bg-pink-500 text-white
                            flex items-center justify-center font-bold">

                    {{ strtoupper(substr($chat->user->name,0,1)) }}

                </div>

                <div class="flex-1">

                    <div class="flex items-center gap-2">

                        <h4 class="font-semibold text-gray-800">
                            {{ $chat->user->name }}
                        </h4>

                        @if($chat->is_read_employee == 0)

                            <span class="bg-red-500 text-white text-xs
                                         px-2 py-1 rounded-full">

                                Pesan Baru

                            </span>

                        @endif

                    </div>

                    <p class="text-sm text-pink-500">
                        {{ $chat->product->name ?? '-' }}
                    </p>

                    @if($chat->messages->count())

                        <p class="text-sm text-gray-500 truncate">

                            {{ $chat->messages->last()->message }}

                        </p>

                    @endif

                </div>

                <div class="text-xs text-gray-400">

                    {{ $chat->updated_at->diffForHumans() }}

                </div>

            </a>

        @empty

            <div class="text-center py-8 text-gray-400">

                Belum ada chat pelanggan

            </div>

        @endforelse

    </div>

</div>


        {{-- QUICK ACTION --}}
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
                        Menu utama karyawan
                    </p>

                </div>

            </div>


            <div class="space-y-4">


                {{-- DAFTAR PESANAN --}}
                <a href="{{ route('karyawan.orders') }}"
                   class="flex items-center justify-center gap-3 bg-gradient-to-r from-blue-500 to-blue-400 hover:scale-[1.02] transition-all duration-300 text-white py-4 rounded-2xl shadow-lg font-semibold">

                    <i data-lucide="package" class="w-5 h-5"></i>

                    <span>Lihat Pesanan</span>

                </a>

                <a href="{{ route('karyawan.chat') }}"
   class="flex items-center justify-center gap-3
          bg-gradient-to-r from-pink-500 to-pink-400
          hover:scale-[1.02]
          transition-all duration-300
          text-white py-4 rounded-2xl shadow-lg font-semibold">

    <i data-lucide="message-circle" class="w-5 h-5"></i>

    <span>
        Chat Pelanggan

        @if($chatBaru > 0)
            ({{ $chatBaru }})
        @endif

    </span>

</a>


                {{-- PESANAN DIPROSES --}}
                <a href="#"
                   class="flex items-center justify-center gap-3 bg-gradient-to-r from-yellow-500 to-orange-400 hover:scale-[1.02] transition-all duration-300 text-white py-4 rounded-2xl shadow-lg font-semibold">

                    <i data-lucide="loader-circle" class="w-5 h-5"></i>

                    <span>Pesanan Diproses</span>

                </a>


                {{-- PESANAN SELESAI --}}
                <a href="#"
                   class="flex items-center justify-center gap-3 bg-gradient-to-r from-green-500 to-emerald-400 hover:scale-[1.02] transition-all duration-300 text-white py-4 rounded-2xl shadow-lg font-semibold">

                    <i data-lucide="badge-check" class="w-5 h-5"></i>

                    <span>Pesanan Selesai</span>

                </a>

            </div>

        </div>

    </div>

</div>

</div>


{{-- ================= LUCIDE ================= --}}
<script src="https://unpkg.com/lucide@latest"></script>

<script>
    lucide.createIcons();
</script>

{{-- ================= CHART JS ================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctxKaryawan = document.getElementById('karyawanChart');

new Chart(ctxKaryawan, {

    type: 'line',

    data: {

        labels: @json($labels),

        datasets: [

            {
                label: 'Pending',
                data: @json($pendingData),
                borderColor: '#facc15',
                backgroundColor: 'rgba(250,204,21,0.15)',
                fill: true,
                tension: 0.4,
                borderWidth: 3
            },

            {
                label: 'Diproses',
                data: @json($diprosesData),
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59,130,246,0.15)',
                fill: true,
                tension: 0.4,
                borderWidth: 3
            },

            {
                label: 'Selesai',
                data: @json($selesaiData),
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34,197,94,0.15)',
                fill: true,
                tension: 0.4,
                borderWidth: 3
            }

        ]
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