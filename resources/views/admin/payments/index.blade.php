<x-app-layout>

<x-slot name="header">
<h2 class="text-xl font-bold text-gray-800">
💳 Manajemen Pembayaran
</h2>
</x-slot>

<div class="py-6">

<div class="max-w-7xl mx-auto">

{{-- ================= STATISTIK ================= --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

<div class="bg-white border-2 border-gray-300 shadow rounded-2xl p-4">
<p class="text-gray-500 text-sm">Total Transaksi</p>
<p class="text-2xl font-bold text-pink-600">{{ $totalOrder }}</p>
</div>

<div class="bg-white border-2 border-gray-300 shadow rounded-2xl p-4">
<p class="text-gray-500 text-sm">Total Pendapatan</p>
<p class="text-2xl font-bold text-green-600">
Rp {{ number_format($totalRevenue,0,',','.') }}
</p>
</div>

<div class="bg-white border-2 border-gray-300 shadow rounded-2xl p-4">
<p class="text-gray-500 text-sm">Pending</p>
<p class="text-2xl font-bold text-yellow-500">{{ $pending }}</p>
</div>

<div class="bg-white border-2 border-gray-300 shadow rounded-2xl p-4">
<p class="text-gray-500 text-sm">Berhasil</p>
<p class="text-2xl font-bold text-green-500">{{ $success }}</p>
</div>

</div>



{{-- ================= TABLE ================= --}}
<div class="bg-white border-2 border-gray-300 shadow rounded-2xl p-6">

<h3 class="text-lg font-bold mb-4">
Daftar Pembayaran
</h3>

<div class="overflow-x-auto">

<table class="w-full text-sm text-left">

<thead class="bg-pink-100 text-gray-700">

<tr>
    <th>#</th>
    <th>Invoice</th>
    <th>User</th>
    <th>Total</th>
    <th>Metode Pembayaran</th>
    <th>Status</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

</thead>

<tbody>

@forelse($orders as $order)

<tr class="border-b hover:bg-gray-50 transition">

<td class="p-3">
{{ $orders->firstItem() + $loop->index }}
</td>

<td class="p-3 font-semibold text-pink-600">
{{ $order->invoice }}
</td>

<td class="p-3">
{{ $order->user->name ?? '-' }}
</td>

<td class="p-3 text-pink-600 font-bold">
Rp {{ number_format($order->total_price,0,',','.') }}
</td>

<td class="p-3">

    @if(optional($order->payment)->payment_method == 'COD')

        <div class="inline-flex items-center px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-bold">
            COD
        </div>

    @else

        <div class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-bold">
            Payment Gateway
        </div>

    @endif

</td>

<td class="p-3">

@if($order->status == 'pending')

<span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-xs font-semibold">
Pending
</span>

@elseif($order->status == 'selesai')

<span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs font-semibold">
Selesai
</span>

@else

<span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs font-semibold">
Diproses
</span>

@endif

</td>

<td class="p-3">
{{ $order->created_at->format('d M Y') }}
</td>

<td class="p-3">

<div class="flex items-center gap-2 justify-center">

{{-- DETAIL --}}
<a href="{{ route('admin.payments.show',$order->id) }}"
class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-xl text-xs font-bold transition">

Detail

</a>


{{-- WHATSAPP --}}
<a href="https://wa.me/62{{ ltrim($order->phone, '0') }}?text={{ urlencode(
'🌸 MISSKY FLORIST 🌸

Pesanan Anda sedang diproses ✅

Invoice: '.$order->invoice.'

Total: Rp '.number_format($order->total_price,0,',','.').'

Status: '.$order->status.'

Terima kasih 💖'
) }}"
target="_blank"
class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-xl text-xs font-bold transition">

WhatsApp

</a>

@if(optional($order->payment)->payment_method == 'COD'
    && $order->status == 'pending')

<form action="{{ route('admin.payments.cod', $order->id) }}"
      method="POST"
      class="inline">

    @csrf
    @method('PUT')

    <button
        class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-xl text-xs font-bold transition">

        COD Selesai

    </button>

</form>

@endif

</div>

</td>

</tr>

@empty



<tr>

<td colspan="7"
class="text-center p-6 text-gray-500">

Belum ada data pembayaran

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>
</div>
<div class="mt-6 flex justify-between items-center">

    <div class="text-sm text-gray-500">
        Menampilkan
        {{ $orders->firstItem() }}
        -
        {{ $orders->lastItem() }}
        dari
        {{ $orders->total() }}
        transaksi
    </div>

    {{ $orders->onEachSide(1)->links() }}

</div>
</x-app-layout>