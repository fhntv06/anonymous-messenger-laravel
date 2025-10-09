<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'receiver_pseudonym' => 'required|string|max:100',
            'page' => 'sometimes|integer|min:1'
        ]);

        $messages = Message::forReceiver($request->receiver_pseudonym)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'data' => $messages->items(),
            'current_page' => $messages->currentPage(),
            'last_page' => $messages->lastPage(),
            'total' => $messages->total()
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'sender_pseudonym' => 'required|string|max:100',
            'receiver_pseudonym' => 'required|string|max:100',
            'message' => 'required|string|max:500',
            'file' => 'sometimes|file|max:10240',
            'expiration_time' => 'required|in:5min,30min,1hour'
        ]);

        $expirationMinutes = match($request->expiration_time) {
            '5min' => 5,
            '30min' => 30,
            '1hour' => 60,
            default => 5
        };
        
        $messageData = [
            'sender_pseudonym' => $request->sender_pseudonym,
            'receiver_pseudonym' => $request->receiver_pseudonym,
            'message' => $request->message,
            'expires_at' => now()->addMinutes($expirationMinutes)
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('messages/files');
            
            $messageData['file_path'] = $path;
            $messageData['file_name'] = $file->getClientOriginalName();
        }

        $message = Message::create($messageData);

        return response()->json($message, 201);
    }

    public function markAsRead(Message $message): JsonResponse
    {
        $message->update(['is_read' => true]);
        
        return response()->json(['success' => true]);
    }

    public function downloadFile(Message $message)
    {
        if (!$message->file_path) {
            abort(404);
        }

        return Storage::download($message->file_path, $message->file_name);
    }
}