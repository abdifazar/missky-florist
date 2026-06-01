<x-app-layout>

<div class="py-6">

    <div class="max-w-7xl mx-auto px-4">

        {{-- HEADER --}}
<div class="p-6 border-b border-pink-100">

    <div class="flex items-center gap-4">

        <div class="w-14 h-14 rounded-2xl bg-pink-100 flex items-center justify-center shadow-md">
            <i data-lucide="bar-chart-3" class="w-7 h-7 text-pink-500"></i>
        </div>

        <div>
            <h2 class="text-3xl font-black text-gray-800">
                Laporan Bulanan
            </h2>

            <p class="text-gray-500 text-sm">
                Data transaksi dan pendapatan toko
            </p>
        </div>

    </div>

</div>

{{-- FILTER --}}
<div class="p-6 bg-pink-50 border-b">

    <form action="{{ route('admin.laporan') }}"
          method="GET"
          class="flex flex-wrap items-end gap-4">

        {{-- BULAN --}}
        <div>

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Bulan
            </label>

            <select name="month"
                    class="border border-pink-200 rounded-xl px-4 py-3 min-w-[180px]">

                <option value="">
                    Semua Bulan
                </option>

                @foreach(range(1,12) as $bulan)

                    <option value="{{ $bulan }}"
                        {{ request('month') == $bulan ? 'selected' : '' }}>

                        {{ DateTime::createFromFormat('!m', $bulan)->format('F') }}

                    </option>

                @endforeach

            </select>

        </div>

        {{-- TAHUN --}}
        <div>

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Tahun
            </label>

            <select name="year"
                    class="border border-pink-200 rounded-xl px-4 py-3 min-w-[180px]">

                <option value="">
                    Semua Tahun
                </option>

                @foreach(range(date('Y'),2024) as $tahun)

                    <option value="{{ $tahun }}"
                        {{ request('year') == $tahun ? 'selected' : '' }}>

                        {{ $tahun }}

                    </option>

                @endforeach

            </select>

        </div>

        {{-- FILTER --}}
        <button
            type="submit"
            class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-3 rounded-xl font-semibold">

            Filter

        </button>

        {{-- RESET --}}
        <a href="{{ route('admin.laporan') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-xl font-semibold">

            Reset

        </a>

        {{-- PDF --}}
        <a href="{{ route('admin.report.download', [
                'month' => request('month'),
                'year' => request('year')
            ]) }}"
           class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-xl font-semibold">

            Download PDF

        </a>

        {{-- EXCEL --}}
        <a href="{{ route('admin.report.excel', [
                'month' => request('month'),
                'year' => request('year')
            ]) }}"
           class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl font-semibold">

            Download Excel

        </a>

    </form>

</div>

<div class="px-6 py-3 bg-white border-b">

    <span class="text-sm text-gray-600">

        Total Data :

        <b>{{ $orders->count() }}</b>

        Transaksi

    </span>

</div>



    <div class="py-6">

        <div class="max-w-7xl mx-auto px-4">

            {{-- CARD --}}
            <div class="bg-white rounded-3xl shadow-xl border border-pink-100 overflow-hidden">

                {{-- HEADER TABLE --}}
                <div class="p-6 border-b bg-gradient-to-r from-pink-50 to-pink-100">

                    <div class="flex items-center gap-3">

                        <div class="bg-pink-500 p-3 rounded-2xl shadow-md">

                            <i data-lucide="file-text" class="w-6 h-6 text-white"></i>

                        </div>

                        <div>

                            <h3 class="font-black text-xl text-pink-600">
                                Data Pesanan
                            </h3>

                            <p class="text-sm text-gray-500">
                                Seluruh transaksi pelanggan
                            </p>

                        </div>

                    </div>

                </div>


                {{-- TABLE --}}
                <div class="overflow-x-auto">

                    <table class="w-full text-sm">

                        <thead class="bg-pink-500 text-white">

                            <tr>

                                <th class="p-4 text-left font-bold">
                                    ID
                                </th>

                                <th class="p-4 text-left font-bold">
                                    Pelanggan
                                </th>

                                <th class="p-4 text-left font-bold">
                                    Produk
                                </th>

                                <th class="p-4 text-left font-bold">
                                    Kategori
                                </th>

                                <th class="p-4 text-left font-bold">
                                    Pembayaran
                                </th>

                                <th class="p-4 text-left font-bold">
                                    Status
                                </th>

                                <th class="p-4 text-left font-bold">
                                    Total
                                </th>

                                <th class="p-4 text-left font-bold">
                                    Tanggal
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($orders as $order)

                                <tr class="border-b hover:bg-pink-50 transition">

                                    {{-- ID --}}
                                    <td class="p-4 font-semibold text-gray-700">
                                        #{{ $order->id }}
                                    </td>


                                    {{-- CUSTOMER --}}
                                    <td class="p-4">

                                        <div class="font-semibold text-gray-800">
                                            {{ $order->user->name ?? '-' }}
                                        </div>

                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $order->phone }}
                                        </div>

                                    </td>


                                    {{-- PRODUK --}}
                                    <td class="p-4">

                                        @foreach($order->items as $item)

                                            <div class="mb-2">

                                                <div class="font-semibold text-gray-800">
                                                    {{ $item->product->name ?? '-' }}
                                                </div>

                                                <div class="text-xs text-gray-500">
                                                    Qty: {{ $item->quantity }}
                                                </div>

                                            </div>

                                        @endforeach

                                    </td>


                                    {{-- KATEGORI --}}
                                    <td class="p-4">

                                        @foreach($order->items as $item)

                                            <div class="mb-2">

                                                <span class="bg-pink-100 text-pink-600 px-3 py-1 rounded-full text-xs font-semibold">

                                                    {{ $item->product->category->name ?? '-' }}

                                                </span>

                                            </div>

                                        @endforeach

                                    </td>


                                    {{-- PEMBAYARAN --}}
                                    <td class="p-4">

                                        <div class="font-semibold text-gray-700">
                                            {{ $order->payment->payment_method ?? '-' }}
                                        </div>

                                        @if(optional($order->payment)->payment_status == 'paid')

                                            <div class="text-xs mt-1 text-green-500 font-bold">
                                                paid
                                            </div>

                                        @else

                                            <div class="text-xs mt-1 text-yellow-500 font-bold">
                                                pending
                                            </div>

                                        @endif

                                    </td>


                                    {{-- STATUS --}}
                                    <td class="p-4">

                                        @if($order->status == 'pending')

                                            <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs font-bold">
                                                Pending
                                            </span>

                                        @elseif($order->status == 'diproses')

                                            <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">
                                                Diproses
                                            </span>

                                        @elseif($order->status == 'selesai')

                                            <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-bold">
                                                Selesai
                                            </span>

                                        @else

                                            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold">
                                                Dibatalkan
                                            </span>

                                        @endif

                                    </td>


                                    {{-- TOTAL --}}
                                    <td class="p-4 font-black text-pink-500">

                                        Rp {{ number_format($order->total_price,0,',','.') }}

                                    </td>


                                    {{-- TANGGAL --}}
                                    <td class="p-4 text-gray-600">

                                        {{ $order->created_at->format('d M Y') }}

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8" class="text-center py-10 text-gray-400">

                                        Tidak ada data laporan

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- FOOTER TOTAL --}}
                <div class="bg-gradient-to-r from-pink-50 to-pink-100 border-t p-6 flex justify-end">

                    <div class="bg-white px-6 py-4 rounded-2xl shadow-md border border-pink-100">

                        <p class="text-sm text-gray-500">
                            Total Pendapatan
                        </p>

                        <h2 class="text-3xl font-black text-pink-600 mt-1">

                            Rp {{ number_format($total,0,',','.') }}

                        </h2>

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

</x-app-layout>