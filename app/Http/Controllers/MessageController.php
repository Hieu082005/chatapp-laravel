<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    /**
     * Lấy lịch sử tin nhắn giữa 2 người
     */
    public function fetchMessages($receiverId)
    {
        $myId = Auth::id();

        $messages = Message::where(function ($q) use ($myId, $receiverId) {
            $q->where('sender_id', $myId)->where('receiver_id', $receiverId);
        })->orWhere(function ($q) use ($myId, $receiverId) {
            $q->where('sender_id', $receiverId)->where('receiver_id', $myId);
        })
        ->whereNull('group_id')
        ->orderBy('created_at', 'asc')
        ->get()
        ->map(function ($msg) {
            $data = $msg->toArray();
            $data['file_url'] = $msg->file_path ? url('/media/' . $msg->file_path) : null;
            return $data;
        });

        return response()->json([
            'status' => 'success',
            'data'   => $messages,
        ]);
    }

    /**
     * Gửi tin nhắn text
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content'     => 'required|string|max:5000',
        ]);

        $message = Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'content'     => $request->content,
            'type'        => 'text',
            'is_read'     => false,
        ]);

        broadcast(new MessageSent($message));

        return response()->json([
            'status' => 'success',
            'data'   => $message,
        ]);
    }

    /**
     * Gửi file (ảnh / video) trong chat 1-1
     */
    public function sendFile(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'file'        => 'required|file|max:51200', // tối đa 50MB
        ]);

        $file      = $request->file('file');
        $mime      = $file->getMimeType();
        $extension = $file->getClientOriginalExtension();
        $fileName  = $file->getClientOriginalName();
        $fileSize  = $file->getSize();

        // Xác định loại
        if (str_starts_with($mime, 'image/')) {
            $type = 'image';
        } elseif (str_starts_with($mime, 'video/')) {
            $type = 'video';
        } else {
            $type = 'file';
        }

        // Lưu vào storage/app/public/messages/
        $path = $file->store('messages', 'public');

        $message = Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'content'     => null,
            'type'        => $type,
            'file_path'   => $path,
            'file_name'   => $fileName,
            'file_size'   => $fileSize,
            'is_read'     => false,
        ]);

        broadcast(new MessageSent($message));

        return response()->json([
            'status' => 'success',
            'data'   => array_merge($message->toArray(), [
                'file_url' => url('/media/' . $path),
            ]),
        ]);
    }

    /**
     * Đánh dấu đã đọc tất cả tin nhắn từ một người
     */
    public function markRead($senderId)
    {
        Message::where('sender_id', $senderId)
               ->where('receiver_id', Auth::id())
               ->where('is_read', false)
               ->update(['is_read' => true]);

        return response()->json(['status' => 'success']);
    }
}