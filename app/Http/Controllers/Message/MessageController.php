<?php

namespace App\Http\Controllers\Message;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\JsonResponse;

class MessageController extends Controller
{
    /**
     * Показать страницу отправки сообщений
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('messenger/Send', [
            'nickname' => $user->name,
            'isAuthenticated' => (bool) $user,
        ]);
    }

    /**
     * Показать страницу просмотра сообщений
     */
    public function showMessages(Request $request): Response
    {
        $user = $request->user();
        $nickname = $user->name;
        $messages = [];

        if ($nickname) {
            $messages = Message::active()
                ->forReceiver($nickname)
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->through(fn ($message) => [
                    'id' => $message->id,
                    'content' => $message->content,
                    'file_path' => $message->file_path,
                    'file_original_name' => $message->file_original_name,
                    'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                    'expires_at' => $message->expires_at->format('Y-m-d H:i:s'),
                ]);
        }

        return Inertia::render('messenger/View', [
            'nickname' => $nickname,
            'messages' => $messages,
        ]);
    }

    /**
     * API: Отправка сообщения
     */
    public function send(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'receiver_nickname' => 'required|string|max:50',
            'content' => 'required|string|max:500',
            'file' => 'nullable|file|max:10240',
            'expires_in' => 'required|in:0,5,30,60'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $filePath = null;
        $fileOriginalName = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileOriginalName = $file->getClientOriginalName();
            $filePath = $file->store('messages', 'public');
        }

        $expiresAt = now()->addMinutes((int) $request->expires_in);

        $message = Message::create([
            'receiver_nickname' => $request->receiver_nickname,
            'content' => $request->content,
            'file_path' => $filePath,
            'file_original_name' => $fileOriginalName,
            'expires_at' => $expiresAt
        ]);

        // TODO: добавить real-time
        broadcast(new \App\Events\NewMessageEvent($message));

        return response()->json([
            'message' => 'Message sent successfully',
            'data' => $message
        ], 201);
    }

    /**
     * API: Получение сообщений
     */
    public function getMessages(Request $request, string $nickname): JsonResponse
    {
        $perPage = $request->get('per_page', 10);

        $messages = Message::active()
            ->forReceiver($nickname)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json($messages);
    }

    /**
     * Скачивание файла
     */
    public function downloadFile($messageId)
    {
        $message = Message::query()->findOrFail($messageId);

        if (!$message->file_path) {
            abort(404);
        }

        return Storage::disk('public')->download($message->file_path, $message->file_original_name);
    }
}
