<x-app-layout>

<x-slot name="header">
<h2 class="text-xl font-bold">Detail Pembayaran</h2>
</x-slot>

<div class="max-w-3xl mx-auto py-6">

<div class="bg-white p-6 rounded-2xl shadow">

<p><b>Order ID:</b> #INV{{ $order->id }}</p>
<p><b>Nama:</b> {{ $order->user->name }}</p>
<p><b>Total:</b> Rp {{ number_format($order->total_price,0,',','.') }}</p>
<p><b>Status:</b> {{ $order->status }}</p>

</div>

</div>

</x-app-layout>