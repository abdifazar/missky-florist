<x-app-layout>

<div class="bg-white rounded-3xl shadow-xl border border-pink-100 overflow-hidden">

    <div class="p-6 border-b border-pink-100">

        <div class="flex items-center gap-3">
    <i data-lucide="clipboard-list" class="w-8 h-8 text-pink-500"></i>

    <h2 class="text-2xl font-bold text-gray-800">
        Riwayat Pesanan
    </h2>
</div>

        <p class="text-gray-500 mt-1">
            Daftar pesanan yang sudah selesai
        </p>

    </div>

    {{-- FILTER --}}
<div class="p-6 bg-pink-50 border-b">

    <form method="GET"
          action="{{ route('karyawan.riwayat') }}"
          class="flex flex-wrap items-end gap-4">

        {{-- FILTER TANGGAL --}}
        <div>

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Tanggal
            </label>

            <input
                type="date"
                name="tanggal"
                value="{{ request('tanggal') }}"
                class="border rounded-xl px-4 py-2">

        </div>

        {{-- FILTER BULAN --}}
        <div>

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Bulan
            </label>

            <input
                type="month"
                name="bulan"
                value="{{ request('bulan') }}"
                class="border rounded-xl px-4 py-2">

        </div>

        {{-- TOMBOL FILTER --}}
        <button
            type="submit"
            class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded-xl font-semibold">

            Filter

        </button>

        {{-- RESET --}}
        <a href="{{ route('karyawan.riwayat') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-xl font-semibold">

            Reset

        </a>

    </form>

</div>

<div class="px-6 py-3 bg-white border-b">

    <span class="text-sm text-gray-600">

        Total Riwayat:

        <b>{{ $orders->total() }}</b>

        Pesanan

    </span>

</div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead>

                <tr class="bg-pink-500 text-white">

    <th class="p-4 text-left">Invoice</th>
    <th class="p-4 text-left">Customer</th>
    <th class="p-4 text-left">Total</th>
    <th class="p-4 text-left">Pembayaran</th>
    <th class="p-4 text-left">Pengambilan</th>
    <th class="p-4 text-left">Tanggal Pesan</th>
    <th class="p-4 text-left">Status</th>

</tr>

            </thead>

            <tbody>

                @forelse($orders as $order)

                <tr class="border-b">

                    <td class="p-4">
                        {{ $order->invoice }}
                    </td>

                    <td class="p-4">
                        {{ $order->name }}
                    </td>

                    <td class="p-4 font-bold text-pink-600">
                        Rp {{ number_format($order->total_price,0,',','.') }}
                    </td>

                    <td class="p-4">
    {{ $order->payment->payment_method ?? '-' }}
</td>

<td class="p-4">

    @if($order->pickup_date)

        <span class="px-3 py-1 rounded-full bg-pink-100 text-pink-700 font-semibold text-sm">
            {{ \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') }}
        </span>

    @else

        -

    @endif

</td>

<td class="p-4">
    {{ $order->created_at->format('d M Y') }}
</td>

                    <td class="p-4">

                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 font-semibold">

                            Selesai

                        </span>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center py-10 text-gray-500">

                        Belum ada riwayat pesanan

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="p-4">

        {{ $orders->links() }}

    </div>

</div>

</x-app-layout>