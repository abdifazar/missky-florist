<x-app-layout>
<div class="max-w-4xl mx-auto p-6 bg-white shadow rounded-xl">

    <h2 class="text-xl font-bold mb-4">
        Invoice #{{ $order->id }}
    </h2>

    <p>Status:
        <span class="font-semibold text-pink-500">
            {{ $order->status }}
        </span>
    </p>

    <hr class="my-4">

    @foreach($order->items as $item)
    <div class="flex justify-between mb-2">
        <span>{{ $item->product->name }} ({{ $item->quantity }})</span>
        <span>Rp {{ number_format($item->price * $item->quantity) }}</span>
    </div>
    @endforeach

    <hr class="my-4">

    <div class="flex justify-between font-bold text-lg">
        <span>Total</span>
        <span>Rp {{ number_format($order->total_price) }}</span>
    </div>

</div>
</x-app-layout>