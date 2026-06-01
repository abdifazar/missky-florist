<p>Status:
    <span class="font-semibold text-pink-500">
        {{ $order->status }}
    </span>
</p>

{{-- 🔥 TARUH DI SINI --}}
<form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="mt-3">
    @csrf

    <select name="status"
            onchange="this.form.submit()"
            class="border p-2 rounded-lg">

        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
        <option value="siap_diambil" {{ $order->status == 'siap_diambil' ? 'selected' : '' }}>Siap Diambil</option>
        <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
        <option value="dibatalkan" {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>

    </select>
</form>