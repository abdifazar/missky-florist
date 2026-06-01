<x-app-layout>

<div class="max-w-6xl mx-auto py-8">

    <div class="bg-white rounded-3xl shadow-lg overflow-hidden">

        {{-- Header --}}
        <div class="bg-pink-500 text-white px-6 py-4 flex items-center gap-3">

            <i data-lucide="message-circle"></i>

            <div>
                <h2 class="font-bold text-lg">
                    Chat Karyawan Missky Florist
                </h2>

                <p class="text-pink-100 text-sm">
                    Biasanya membalas dalam beberapa menit
                </p>
            </div>

        </div>

        <div class="grid md:grid-cols-3">

            {{-- PRODUK --}}
            <div class="border-r bg-gray-50 p-5">

                <img
                    src="{{ asset('storage/'.$product->image) }}"
                    class="w-full h-56 object-cover rounded-2xl">

                <h3 class="font-bold text-lg mt-4">
                    {{ $product->name }}
                </h3>

                <div class="text-pink-600 font-bold text-xl">
                    Rp {{ number_format($product->price,0,',','.') }}
                </div>

                <p class="text-gray-500 text-sm mt-2">
                    Produk yang sedang ditanyakan
                </p>

            </div>

            {{-- CHAT --}}
            <div class="md:col-span-2 flex flex-col h-[650px]">

                {{-- Isi Chat --}}
                <div class="flex-1 overflow-y-auto p-6 space-y-4">

                    <div class="flex">

                        <div class="bg-gray-100 px-4 py-3 rounded-2xl max-w-md">

                            Halo 👋

                            Ada yang ingin ditanyakan mengenai
                            <b>{{ $product->name }}</b> ?

                        </div>

                    </div>

                </div>

                {{-- Input --}}
                <form action="#" method="POST"
                    class="border-t p-4 flex gap-3">

                    @csrf

                    <input type="hidden"
                           name="product_id"
                           value="{{ $product->id }}">

                    <input
                        type="text"
                        name="message"
                        placeholder="Tulis pesan..."
                        class="flex-1 border rounded-xl px-4 py-3">

                    <button
                        class="bg-pink-500 hover:bg-pink-600
                               text-white px-6 rounded-xl">

                        Kirim
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</x-app-layout>