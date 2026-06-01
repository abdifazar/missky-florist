<x-app-layout>

<x-slot name="header">
    <h2 class="text-xl font-bold text-gray-800">
        📦 Kelola Pesanan
    </h2>
</x-slot>

<div class="py-6">

<div class="max-w-7xl mx-auto">

    {{-- ================= STATISTIK ================= --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

        <div class="bg-white border-2 border-gray-300 shadow rounded-2xl p-4">
            <p class="text-gray-500 text-sm">Total Pesanan</p>
            <p class="text-2xl font-bold text-pink-600">
                {{ $orders->count() }}
            </p>
        </div>

        <div class="bg-white border-2 border-gray-300 shadow rounded-2xl p-4">
            <p class="text-gray-500 text-sm">Pending</p>
            <p class="text-2xl font-bold text-yellow-500">
                {{ $orders->where('status','pending')->count() }}
            </p>
        </div>

        <div class="bg-white border-2 border-gray-300 shadow rounded-2xl p-4">
            <p class="text-gray-500 text-sm">Diproses</p>
            <p class="text-2xl font-bold text-blue-500">
                {{ $orders->where('status','diproses')->count() }}
            </p>
        </div>

        <div class="bg-white border-2 border-gray-300 shadow rounded-2xl p-4">
            <p class="text-gray-500 text-sm">Selesai</p>
            <p class="text-2xl font-bold text-green-500">
                {{ $orders->where('status','selesai')->count() }}
            </p>
        </div>

    </div>



   {{-- ================= TABLE ================= --}}
<div class="bg-white rounded-3xl shadow-xl border border-pink-200 overflow-hidden">

    {{-- HEADER --}}
    <div class="px-6 py-5 border-b border-pink-100 bg-gradient-to-r from-pink-50 to-white">

        <div class="flex items-center gap-3">

    <i data-lucide="package-check"
       class="w-7 h-7 text-pink-500"></i>

    <h3 class="text-xl font-bold text-gray-800">
        Daftar Pesanan
    </h3>

</div>

        <p class="text-sm text-gray-500 mt-1">
            Kelola dan proses pesanan pelanggan
        </p>

    </div>

    {{-- TABLE --}}
    <div class="overflow-x-auto">

        <table class="w-full table-fixed text-sm">

            {{-- HEAD --}}
            <thead
                class="bg-gradient-to-r from-pink-500 to-pink-400 text-white">

                <tr>

                    <th class="px-4 py-4 text-left font-semibold">
                        #
                    </th>

                    <th class="px-4 py-4 text-left font-semibold">
                        Customer
                    </th>

                    <th class="px-4 py-4 text-left font-semibold">
                        Produk
                    </th>

                    <th class="px-4 py-4 text-left font-semibold">
                        Request
                    </th>

                    <th class="px-4 py-4 text-left font-semibold">
                        Total
                    </th>

                    <th class="px-4 py-4 text-left font-semibold">
                        Pembayaran
                    </th>

                    <th class="px-4 py-4 text-center font-semibold">
                        Status
                    </th>

                    <th class="px-4 py-4 text-center font-semibold">
                        Pengambilan
                    </th>

                    <th class="px-4 py-4 text-center font-semibold">
                        Tanggal
                    </th>

                    <th class="px-4 py-4 text-center font-semibold">
                        Aksi
                    </th>

                </tr>

            </thead>

            {{-- BODY --}}
            <tbody>

                @forelse($orders as $order)

                <tr
                    class="{{ $loop->even ? 'bg-pink-50/30' : 'bg-white' }}
                    border-b border-pink-100
                    hover:bg-pink-50
                    transition-all duration-200">

                    {{-- NOMOR --}}
                    <td class="px-4 py-4">

                        <div
                            class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold">

                            {{ $orders->firstItem() + $loop->index }}

                        </div>

                    </td>


                    {{-- CUSTOMER --}}
                    <td class="px-4 py-4">

                        <div class="font-bold text-gray-800">

                            {{ $order->name }}

                        </div>

                        <div class="text-xs text-pink-500 mt-1">

                            {{ $order->phone }}

                        </div>

                    </td>


                    {{-- PRODUK --}}
                    <td class="px-4 py-4 min-w-[180px]">

                        @foreach($order->items as $item)

<div class="text-sm mb-1">

    • {{ $item->product->name }}

    <span class="text-pink-500 font-semibold">
        ({{ $item->quantity }}x)
    </span>

</div>

@endforeach

                    </td>


                    {{-- REQUEST --}}
                    <td class="px-4 py-4 min-w-[180px]">

                        @foreach($order->items as $item)

                        @if(!empty($item->request))

                        <div
                            class="mb-2 bg-pink-50 border-l-4 border-pink-500 rounded-r-xl p-3">

                            <div
                                class="text-xs font-bold text-pink-600 mb-1">

                                {{ $item->product->name }}

                            </div>

                            <div class="text-sm text-gray-700 line-clamp-2">

                                {{ $item->request }}

                            </div>

                        </div>

                        @else

                        <div
                            class="mb-2 text-xs italic text-gray-400">

                            Tidak ada request

                        </div>

                        @endif

                        @endforeach

                    </td>


                    {{-- TOTAL --}}
                    <td class="px-4 py-4">

                        <span
                            class="text-lg font-black text-pink-600">

                            Rp {{ number_format($order->total_price,0,',','.') }}

                        </span>

                    </td>


                    {{-- PEMBAYARAN --}}
                    <td class="px-4 py-4">

@if($order->payment)

    @php
        $method = strtolower($order->payment->payment_method);
    @endphp

    @if($method == 'qris')

        <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-xs font-bold">
            QRIS
        </span>

    @elseif($method == 'transfer')

        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
            Transfer Bank
        </span>

    @elseif($method == 'cod')

        <span class="px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-bold">
            COD
        </span>

    @else

        <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-bold">
            Gateway
        </span>

    @endif

@else

    <span class="text-xs text-gray-400 italic">
        Belum ada pembayaran
    </span>

@endif

</td>

                    

                        


                    {{-- STATUS --}}
                    <td class="px-4 py-4 text-center">

                        @if($order->status == 'pending')

                        <span
                            class="px-3 py-1 bg-yellow-100 text-yellow-700 border border-yellow-300 rounded-full text-xs font-bold">

                            Pending

                        </span>

                        @elseif($order->status == 'diproses')

                        <span
                            class="px-3 py-1 bg-blue-100 text-blue-700 border border-blue-300 rounded-full text-xs font-bold">

                            Diproses

                        </span>

                        @elseif($order->status == 'selesai')

                        <span
                            class="px-3 py-1 bg-green-100 text-green-700 border border-green-300 rounded-full text-xs font-bold">

                            Selesai

                        </span>

                        @endif

                    </td>


                    {{-- TANGGAL --}}
                    <td class="px-4 py-4 text-center whitespace-nowrap">

    <span
        class="px-3 py-1 bg-pink-100 text-pink-700 rounded-full text-xs font-semibold">

        {{ \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') }}

    </span>

</td>

<td class="px-4 py-4 text-center whitespace-nowrap">

    {{ $order->created_at->format('d M Y') }}

</td>


                    {{-- AKSI --}}
                    <td class="px-4 py-4">

                        <div
                            class="flex flex-wrap items-center justify-center gap-2">

                            {{-- PROSES --}}
                            @if($order->status == 'pending')

                            <form
                                action="{{ route('karyawan.orders.status',$order->id) }}"
                                method="POST">

                                @csrf
                                @method('PUT')

                                <input
                                    type="hidden"
                                    name="status"
                                    value="diproses">

                                <button
                                    class="bg-blue-500 hover:bg-blue-600 text-white min-w-[90px] px-3 py-2 rounded-xl text-xs font-bold transition">

                                    Proses

                                </button>

                            </form>

                            @endif


                            {{-- SELESAI --}}
                            @if($order->status == 'diproses')

                            <button
                                type="button"
                                onclick="openCODModal(
                                    {{ $order->id }},
                                    {{ $order->total_price }}
                                )"
                                class="bg-green-500 hover:bg-green-600 text-white min-w-[90px] px-3 py-2 rounded-xl text-xs font-bold transition">

                                Selesai

                            </button>

                            @endif


                            {{-- WHATSAPP --}}
                            
                            @if(!$order->is_contacted)

<form
    action="{{ route('karyawan.orders.whatsapp',$order->id) }}"
    method="GET">

    <button
        type="submit"
        class="bg-green-500 hover:bg-green-600
               text-white min-w-[120px]
               px-3 py-2 rounded-xl
               text-xs font-bold">

        WhatsApp

    </button>

</form>

@else

<span
    class="bg-gray-500
           text-white
           min-w-[120px]
           px-3 py-2
           rounded-xl
           text-xs font-bold
           inline-flex justify-center">

    Sudah Dihubungi

</span>

@endif
</div>

                    </td>

                </tr>

                @empty

<tr>
    <td
        colspan="9"
        class="py-10 text-center text-gray-500">

        Belum ada pesanan

    </td>
</tr>

@endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- PAGINATION --}}
<div class="mt-6">
    {{ $orders->links() }}
</div>

</div>

</div>
</div>

{{-- MODAL COD --}}
<div
    id="codModal"
    class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center">

    <div class="bg-white rounded-3xl w-full max-w-md p-6 shadow-2xl">

        <h2 class="text-xl font-bold mb-5 text-gray-800">
            Pembayaran COD
        </h2>

        <form
            id="codForm"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label class="text-sm text-gray-500">
                    Total Tagihan
                </label>

                <input
                    id="totalTagihan"
                    type="text"
                    readonly
                    class="w-full mt-1 rounded-xl border-gray-300 bg-gray-100">

            </div>

            <div class="mb-4">

    <label class="text-sm text-gray-500">
        Tunai
    </label>

    <input
        id="tunai"
        name="tunai"
        type="number"
        required
        min="1"
        class="w-full mt-1 rounded-xl border-gray-300"
        oninput="hitungKembalian()">

</div>

<p
    id="errorTunai"
    class="hidden text-red-500 text-sm mt-2">

    Nominal tunai kurang dari total tagihan

</p>

            <div class="mb-6">

                <label class="text-sm text-gray-500">
                    Kembalian
                </label>

                <input
                    id="kembalian"
                    type="text"
                    readonly
                    class="w-full mt-1 rounded-xl border-gray-300 bg-gray-100">

            </div>

            <div class="flex gap-3">

                <button
                    type="button"
                    onclick="closeCODModal()"
                    class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 rounded-xl">

                    Batal

                </button>

                <button
    id="btnSimpan"
    type="submit"
    disabled
    class="flex-1 bg-green-500 text-white py-2 rounded-xl disabled:opacity-50">

    Selesaikan Pesanan

</button>

            </div>

        </form>

    </div>

</div>


<script>

let totalHarga = 0;

function openCODModal(orderId,total)
{
    totalHarga = total;

    document
        .getElementById('codModal')
        .classList.remove('hidden');

    document
        .getElementById('totalTagihan')
        .value =
        'Rp ' +
        total.toLocaleString('id-ID');

    document
        .getElementById('tunai')
        .value = '';

    document
        .getElementById('kembalian')
        .value = 'Rp 0';

    document
        .getElementById('btnSimpan')
        .disabled = true;

    document
        .getElementById('errorTunai')
        .classList.add('hidden');

    document
        .getElementById('codForm')
        .action =
        '/karyawan/orders/' +
        orderId +
        '/selesai';
}

function closeCODModal()
{
    document
        .getElementById('codModal')
        .classList.add('hidden');
}

function hitungKembalian()
{
    let tunai =
        parseInt(
            document.getElementById('tunai').value
        ) || 0;

    let kembali =
        tunai - totalHarga;

    document
        .getElementById('kembalian')
        .value =
        'Rp ' +
        Math.max(kembali,0)
        .toLocaleString('id-ID');

    if(tunai < totalHarga){

        document
            .getElementById('btnSimpan')
            .disabled = true;

        document
            .getElementById('errorTunai')
            .classList.remove('hidden');

    }else{

        document
            .getElementById('btnSimpan')
            .disabled = false;

        document
            .getElementById('errorTunai')
            .classList.add('hidden');
    }
}

</script>

</x-app-layout>