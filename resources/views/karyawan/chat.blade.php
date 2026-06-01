@php
use Illuminate\Support\Str;
@endphp

<x-app-layout>

<div class="p-6">

    <div class="bg-white rounded-3xl shadow p-6">

        <div class="flex justify-between items-center mb-6">

            <div class="flex items-center gap-3">
    <i data-lucide="message-circle" class="w-8 h-8 text-pink-500"></i>

    <h2 class="text-2xl font-bold text-gray-800">
        Chat Pelanggan
    </h2>
</div>

            <span class="bg-pink-100 text-pink-600 px-3 py-1 rounded-lg text-sm font-semibold">
                {{ $chats->count() }} Chat
            </span>

        </div>

        @forelse($chats as $chat)

            <div class="
                border rounded-xl p-4 mb-3 transition-all

                {{ !$chat->is_read
                    ? 'border-red-300 bg-red-50'
                    : 'hover:bg-pink-50'
                }}
            ">

                {{-- Header --}}
                <div class="flex justify-between items-start">

                    <div class="flex gap-3">

                        {{-- Avatar --}}
                        <div
                            class="w-10 h-10 rounded-full bg-pink-500
                                   text-white flex items-center justify-center
                                   font-bold">

                            {{ strtoupper(substr($chat->user->name,0,1)) }}

                        </div>

                        <div>

                            <h3 class="font-semibold text-lg leading-none">
                                {{ $chat->user->name }}
                            </h3>

                            <p class="text-sm text-gray-500">
                                {{ $chat->user->email }}
                            </p>

                            <p class="text-xs text-gray-400 mt-1">
                                {{ $chat->created_at->format('d M Y H:i') }}
                            </p>

                        </div>

                    </div>

                    <div class="flex gap-2">

                       @if(!$chat->is_read_employee)

<span
    class="px-2 py-1
           bg-red-500 text-white
           text-xs rounded-full">

    Pesan Baru

</span>

@endif

                        <span
                            class="px-2 py-1 rounded-full text-xs font-semibold

                            {{ $chat->status == 'open'
                                ? 'bg-green-100 text-green-600'
                                : 'bg-gray-100 text-gray-600'
                            }}">

                            {{ ucfirst($chat->status) }}

                        </span>

                    </div>

                </div>

                {{-- Produk --}}
                @if($chat->product)

                    <div class="flex items-center gap-3 mt-4">

                        <img
                            src="{{ asset('storage/'.$chat->product->image) }}"
                            class="w-14 h-14 rounded-lg object-cover border">

                        <div>

                            <div class="font-semibold text-pink-600">
                                {{ $chat->product->name }}
                            </div>

                            <div class="text-sm text-gray-500">
                                Rp {{ number_format($chat->product->price,0,',','.') }}
                            </div>

                        </div>

                    </div>

                @endif

                {{-- Pesan terakhir --}}
                @if($chat->messages->count())

                    <div class="mt-3 bg-gray-50 rounded-lg px-3 py-2">

                        <div class="flex justify-between mb-1">

                            <span class="text-sm font-medium">
                                Pesan terakhir
                            </span>

                            <span class="text-xs text-gray-400">

                                {{ $chat->messages->last()->created_at->diffForHumans() }}

                            </span>

                        </div>

                        <p class="text-sm text-gray-600">

                            {{ Str::limit(
                                $chat->messages->last()->message,
                                100
                            ) }}

                        </p>

                    </div>

                @endif

                {{-- Footer --}}
                <div class="flex justify-between items-center mt-3">

                    <span class="text-sm text-gray-500">

                        {{ $chat->messages->count() }} pesan

                    </span>

                    <a
                        href="{{ route('chat.show', $chat->id) }}"
                        class="bg-pink-500 hover:bg-pink-600
                               text-white px-4 py-2 rounded-lg text-sm">

                        Buka Chat

                    </a>

                </div>

            </div>

        @empty

            <div class="text-center py-12 text-gray-500">

                Belum ada chat pelanggan

            </div>

        @endforelse

    </div>

</div>

</x-app-layout>