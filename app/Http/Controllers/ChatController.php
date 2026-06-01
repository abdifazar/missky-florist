<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\BouquetProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // =========================
    // BUKA CHAT
    // =========================
   public function index($chatId)
{
    $chat = Chat::with([
        'product',
        'user',
        'messages.sender'
    ])->findOrFail($chatId);

    if (Auth::user()->role === 'karyawan') {

        $chat->is_read_employee = 1;

    } else {

        $chat->is_read_user = 1;
    }

    $chat->save();

    return view('chat.index', compact('chat'));
}

    // =========================
    // KIRIM PESAN
    // =========================
    public function send(Request $request)
{
    $request->validate([
        'chat_id' => 'required|exists:chats,id',
        'message' => 'required|string'
    ]);

    ChatMessage::create([
        'chat_id'   => $request->chat_id,
        'sender_id' => Auth::id(),
        'message'   => $request->message
    ]);

    $chat = Chat::findOrFail($request->chat_id);

    /*
    |--------------------------------------------------------------------------
    | USER KIRIM PESAN
    |--------------------------------------------------------------------------
    */
    if (Auth::user()->role === 'user') {

        $chat->is_read_employee = 0;
        $chat->is_read_user     = 1;

    }
    /*
    |--------------------------------------------------------------------------
    | KARYAWAN KIRIM PESAN
    |--------------------------------------------------------------------------
    */
    else {

        $chat->is_read_user     = 0;
        $chat->is_read_employee = 1;

    }

    $chat->save();

    return back();
}

    // =========================
    // LIST CHAT USER
    // =========================
    public function list()
    {
        $chats = Chat::with([
            'user',
            'product',
            'messages'
        ])
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

        return view('chat.list', compact('chats'));
    }

    // =========================
    // CHAT DARI HALAMAN PRODUK
    // =========================
    public function openProductChat($productId)
    {
        $product = BouquetProduct::findOrFail($productId);

        $chat = Chat::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        // Jika belum ada chat
        if (!$chat) {

            $chat = Chat::create([
                'user_id'          => Auth::id(),
                'product_id'       => $product->id,
                'status'           => 'open',
                'is_read_user'     => 1,
                'is_read_employee' => 0
            ]);

            ChatMessage::create([
                'chat_id'   => $chat->id,
                'sender_id' => Auth::id(),
                'message'   => "Halo 👋 Saya ingin bertanya mengenai {$product->name}"
            ]);
        }

        return redirect()->route('chat.show', $chat->id);
    }
}