<?php

namespace App\Http\Controllers;

use App\Models\Chat;

class KaryawanChatController extends Controller
{
    public function index()
    {
        $chats = Chat::with([
            'user',
            'product'
        ])->latest()->get();

        return view(
            'karyawan.chat',
            compact('chats')
        );
    }

    public function show($id)
{
    $chat = Chat::with([
        'product',
        'user',
        'messages.sender'
    ])->findOrFail($id);

    $chat->update([
        'is_read' => true
    ]);

    return view(
        'chat.index',
        compact('chat')
    );
}

    public function chat()
{
    $chats = Chat::with([
        'user',
        'product',
        'messages'
    ])
    ->latest()
    ->get();

    return view(
        'karyawan.chat',
        compact('chats')
    );
}
}