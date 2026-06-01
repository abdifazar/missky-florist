<x-app-layout>

<div class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow">

    <h2 class="text-xl font-bold mb-4 text-gray-800">
        Form Pemesanan
    </h2>

    {{-- INFO PRODUK --}}
    <div class="mb-4 p-4 bg-pink-50 rounded-xl">
        <p class="font-semibold">{{ $product->name }}</p>
        <p class="text-pink-600 font-bold">
            Rp {{ number_format($product->price,0,',','.') }}
        </p>
    </div>

    {{-- FORM --}}
    <form action="{{ route('order.whatsapp') }}" method="POST">
        @csrf

        <input type="hidden" name="product" value="{{ $product->name }}">
        <input type="hidden" name="price" value="{{ $product->price }}">

        {{-- NAMA --}}
        <label class="block mb-1 text-sm">Nama</label>
        <input type="text" name="name"
            class="w-full border p-2 rounded mb-3"
            value="{{ auth()->user()->name ?? '' }}"
            required>

        {{-- NO HP --}}
        <label class="block mb-1 text-sm">No WhatsApp</label>
        <input type="text" name="phone"
            class="w-full border p-2 rounded mb-3"
            placeholder="628xxxx"
            required>

        {{-- JUMLAH --}}
        <label class="block mb-1 text-sm">Jumlah</label>
        <input type="number" name="qty"
            class="w-full border p-2 rounded mb-3"
            value="1"
            min="1"
            required>

        {{-- CATATAN --}}
        <label class="block mb-1 text-sm">Catatan</label>
        <textarea name="note"
            class="w-full border p-2 rounded mb-4"
            placeholder="Contoh: warna biru"></textarea>

        {{-- BUTTON --}}
        <button
            class="w-full bg-pink-600 hover:bg-pink-700 text-white py-2 rounded-xl font-bold transition">
            Kirim Pesanan
        </button>

    </form>

</div>

</x-app-layout>