<x-app-layout>

<div class="max-w-6xl mx-auto py-8">

    <div class="bg-white rounded-3xl shadow overflow-hidden">

        {{-- Header --}}
        <div class="bg-pink-500 text-white p-5">
            <h2 class="text-xl font-bold">
                💬 Chat Karyawan Missky Florist
            </h2>
        </div>

        <div class="grid md:grid-cols-3">

            {{-- SIDEBAR PRODUK --}}
            <div class="border-r bg-pink-50 p-5">

                @if($chat->product)

<div class="p-5 border-r">

    <img
        src="{{ asset('storage/'.$chat->product->image) }}"
        class="w-full h-48 object-cover rounded-xl">

    <h3 class="font-bold mt-3">
        {{ $chat->product->name }}
    </h3>

    <p class="text-pink-500 font-semibold">
        Rp {{ number_format($chat->product->price,0,',','.') }}
    </p>

</div>

@else

<div class="p-5 border-r">

    <p class="text-gray-500">
        Produk tidak ditemukan
    </p>

</div>

@endif

            </div>

            {{-- AREA CHAT --}}
            <div class="md:col-span-2 flex flex-col h-[650px]">

                {{-- LIST PESAN --}}
                <div class="flex-1 overflow-y-auto p-5 bg-gray-50">

                    @forelse($chat->messages as $message)

                        <div class="mb-4 {{ $message->sender_id == auth()->id() ? 'text-right' : 'text-left' }}">

                            <div class="inline-block max-w-[75%] px-4 py-3 rounded-2xl shadow

                                {{ $message->sender_id == auth()->id()
                                    ? 'bg-pink-500 text-white'
                                    : 'bg-white border' }}">

                                <div class="text-sm">
                                    {{ $message->message }}
                                </div>

                                <div class="text-xs mt-2 opacity-70">
                                    {{ $message->created_at->format('d M Y H:i') }}
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="bg-pink-50 border border-pink-200 rounded-xl p-4">

                            Halo Admin 👋 <br>

                            Saya ingin bertanya mengenai produk:

                            <strong>
                                {{ $chat->product->name ?? '-' }}
                            </strong>

                        </div>

                    @endforelse

                </div>

                {{-- FORM CHAT --}}
                <form
                    action="{{ route('chat.send') }}"
                    method="POST"
                    class="border-t bg-white p-4 flex gap-3">

                    @csrf

                    <input
                        type="hidden"
                        name="chat_id"
                        value="{{ $chat->id }}">

                    <input
                        type="text"
                        name="message"
                        required
                        placeholder="Tulis pesan..."
                        class="flex-1 border rounded-xl px-4 py-3 focus:ring-pink-500 focus:border-pink-500">

                    <button
                        type="submit"
                        class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-xl font-semibold">

                        Kirim

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</x-app-layout>