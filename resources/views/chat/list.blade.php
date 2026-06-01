<x-app-layout>

<div class="max-w-6xl mx-auto py-8">

    <div class="bg-white rounded-2xl shadow p-6">

        <h1 class="text-2xl font-bold mb-6">
            💬 Chat Produk
        </h1>

        @forelse($chats as $chat)

            <a href="{{ route('chat.show', $chat->id) }}"
               class="flex items-center gap-4 border rounded-2xl p-4 mb-4 hover:bg-pink-50 transition">

                {{-- FOTO PRODUK --}}
                <div class="w-24 h-24 flex-shrink-0">

                    @if($chat->product && $chat->product->image)

                        <img
                            src="{{ asset('storage/'.$chat->product->image) }}"
                            alt="{{ $chat->product->name }}"
                            class="w-full h-full object-cover rounded-xl">

                    @else

                        <div class="w-full h-full bg-gray-200 rounded-xl flex items-center justify-center text-gray-400">
                            No Image
                        </div>

                    @endif

                </div>

                {{-- INFO PRODUK --}}
                <div class="flex-1">

                    <h3 class="font-bold text-lg text-gray-800">
                        {{ $chat->product->name ?? 'Produk Tidak Ditemukan' }}
                    </h3>

                    @if($chat->product)
                        <p class="text-pink-500 font-semibold mt-1">
                            Rp {{ number_format($chat->product->price,0,',','.') }}
                        </p>
                    @endif

                    <div class="mt-2 flex items-center gap-3">

                        <span class="
                            px-3 py-1 rounded-full text-xs font-semibold
                            {{ $chat->status == 'open'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-gray-200 text-gray-600' }}
                        ">
                            {{ ucfirst($chat->status) }}
                        </span>

                        <span class="text-xs text-gray-500">
                            {{ $chat->updated_at->diffForHumans() }}
                        </span>

                    </div>

                </div>

                {{-- ICON CHAT --}}
                <div class="text-pink-500">
                    <i data-lucide="message-circle" class="w-7 h-7"></i>
                </div>

            </a>

        @empty

            <div class="text-center py-10 text-gray-500">

                <i data-lucide="messages-square"
                   class="w-12 h-12 mx-auto mb-3 text-gray-300"></i>

                Belum ada chat produk.

            </div>

        @endforelse

    </div>

</div>

</x-app-layout>