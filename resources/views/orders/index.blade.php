<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-pink-600 flex items-center gap-3">

    <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center">

        <i data-lucide="package"
           class="w-5 h-5 text-pink-500"></i>

    </div>

    Pesanan Saya

</h2>

            <span class="text-sm text-gray-500">
                {{ now()->format('d M Y') }}
            </span>
        </div>
    </x-slot>


    <div class="p-6">

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-pink-100">

            {{-- HEADER --}}
            <div class="bg-gradient-to-r from-pink-500 to-pink-400 px-6 py-5">

                <div class="flex items-center gap-4">

                   

                    

    <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center shadow-lg">
        <i data-lucide="shopping-bag" class="w-7 h-7 text-white"></i>
    </div>

    <div>
        <h1 class="text-white text-2xl font-black">
            Riwayat Pesanan
        </h1>

        <p class="text-pink-100 text-sm">
            Daftar seluruh pesanan yang pernah dibuat
        </p>
    </div>

</div>


            {{-- TABLE --}}
            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-pink-500 text-white">

                        <tr>

                            <th class="text-left px-6 py-4 font-semibold">
                                Invoice
                            </th>

                            <th class="text-left px-6 py-4 font-semibold">
                                Tanggal
                            </th>

                            <th class="text-left px-6 py-4 font-semibold">
                                Total
                            </th>

                            <th class="text-left px-6 py-4 font-semibold">
                                Status
                            </th>

                            <th class="text-center px-6 py-4 font-semibold">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-pink-100 bg-white">

                        @forelse($orders as $order)

                        <tr class="hover:bg-pink-50 transition duration-200">

                            {{-- INVOICE --}}
                            <td class="px-6 py-5">

                                <div class="font-bold text-gray-800">
                                    {{ $order->invoice ?? 'INV-' . $order->id }}
                                </div>

                                <div class="text-xs text-gray-400 mt-1">
                                    Order #{{ $order->id }}
                                </div>

                            </td>


                            {{-- TANGGAL --}}
                            <td class="px-6 py-5 text-gray-700">

                                {{ $order->created_at->format('d M Y') }}

                            </td>


                            {{-- TOTAL --}}
                            <td class="px-6 py-5">

                                <span class="font-bold text-pink-600 text-lg">

                                    Rp {{ number_format($order->total_price,0,',','.') }}

                                </span>

                            </td>


                            {{-- STATUS --}}
                            <td class="px-6 py-5">

                                @if($order->status == 'pending')

                                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">
                                        Pending
                                    </span>

                                @elseif($order->status == 'diproses')

                                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                        Diproses
                                    </span>

                                @elseif($order->status == 'selesai')

                                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                        Selesai
                                    </span>

                                @else

                                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-gray-100 text-gray-700">
                                        {{ $order->status }}
                                    </span>

                                @endif

                            </td>


                            {{-- AKSI --}}
                            <td class="px-6 py-5 text-center">

                                <a href="{{ route('orders.show', $order->id) }}"
   class="inline-flex items-center gap-2 bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-xl text-sm font-semibold transition shadow">

    <i data-lucide="eye" class="w-4 h-4"></i>

    Detail

</a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5" class="py-16 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-24 h-24 bg-pink-100 rounded-full flex items-center justify-center mb-4">

    <i data-lucide="package-search"
       class="w-12 h-12 text-pink-500"></i>

</div>

                                    <h3 class="text-xl font-bold text-gray-700 mb-2">
                                        Belum Ada Pesanan
                                    </h3>

                                    <p class="text-gray-500 mb-5">
                                        Temukan bouquet favorit untuk orang tersayang
                                    </p>

                                    <a href="{{ route('catalog.index') }}"
   class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-2xl font-semibold shadow inline-flex items-center gap-2">

    <i data-lucide="shopping-bag" class="w-5 h-5"></i>

    Belanja Sekarang

</a>

                                </div>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
{{-- PAGINATION --}}
@if($orders->hasPages())
<div class="px-6 py-5 border-t border-pink-100 bg-pink-50">
    {{ $orders->links() }}
</div>
@endif
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>

<script>
    lucide.createIcons();
</script>

</x-app-layout>