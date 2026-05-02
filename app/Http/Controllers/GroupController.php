<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Message;
use App\Events\GroupMessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GroupController extends Controller
{
    /**
     * Lấy danh sách nhóm của user hiện tại
     */
    public function myGroups()
    {
        $userId = Auth::id();

        $groups = Group::whereHas('groupMembers', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->with(['latestMessage.sender', 'members'])
        ->get()
        ->map(function ($group) use ($userId) {
            return [
                'id'          => $group->id,
                'name'        => $group->name,
                'avatar'      => $group->avatar ? asset('storage/' . $group->avatar) : null,
                'description' => $group->description,
                'created_by'  => $group->created_by,
                'member_count'=> $group->members->count(),
                'latest_message' => $group->latestMessage ? [
                    'content'    => $group->latestMessage->content,
                    'type'       => $group->latestMessage->type,
                    'sender_id'  => $group->latestMessage->sender_id,
                    'created_at' => $group->latestMessage->created_at,
                    'sender_name'=> $group->latestMessage->sender?->name,
                ] : null,
            ];
        });

        return response()->json(['status' => 'success', 'data' => $groups]);
    }

    /**
     * Tạo nhóm mới
     */
    public function create(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:100',
            'member_ids'   => 'nullable|array',
            'member_ids.*' => 'exists:users,id',
        ]);

        $group = Group::create([
            'name'       => $request->name,
            'created_by' => Auth::id(),
            'description'=> $request->description ?? null,
        ]);

        // Thêm người tạo với role admin
        GroupMember::create([
            'group_id' => $group->id,
            'user_id'  => Auth::id(),
            'role'     => 'admin',
        ]);

        // Thêm các thành viên khác
        foreach ($request->member_ids ?? [] as $memberId) {
            if ($memberId != Auth::id()) {
                GroupMember::firstOrCreate([
                    'group_id' => $group->id,
                    'user_id'  => $memberId,
                ], ['role' => 'member']);
            }
        }

        $group->load('members');

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'          => $group->id,
                'name'        => $group->name,
                'avatar'      => null,
                'created_by'  => $group->created_by,
                'member_count'=> $group->members->count(),
                'latest_message' => null,
            ],
        ]);
    }

    /**
     * Lấy tin nhắn của nhóm
     */
    public function fetchMessages($groupId)
    {
        $userId = Auth::id();

        // Kiểm tra user có trong nhóm không
        $isMember = GroupMember::where('group_id', $groupId)
                               ->where('user_id', $userId)
                               ->exists();

        if (!$isMember) {
            return response()->json(['status' => 'error', 'message' => 'Không có quyền truy cập'], 403);
        }

        $messages = Message::where('group_id', $groupId)
                           ->with('sender')
                           ->orderBy('created_at', 'asc')
                           ->get()
                           ->map(function ($msg) {
                               return [
                                   'id'         => $msg->id,
                                   'group_id'   => $msg->group_id,
                                   'sender_id'  => $msg->sender_id,
                                   'content'    => $msg->content,
                                   'type'       => $msg->type,
                                   'file_path'  => $msg->file_path,
                                   'file_name'  => $msg->file_name,
                                   'file_size'  => $msg->file_size,
                                   'file_url'   => $msg->file_path ? url('/media/' . $msg->file_path) : null,
                                   'created_at' => $msg->created_at,
                                   'sender' => [
                                       'id'     => $msg->sender->id,
                                       'name'   => $msg->sender->name,
                                       'avatar' => $msg->sender->avatar
                                           ? asset('storage/' . $msg->sender->avatar)
                                           : 'https://ui-avatars.com/api/?name=' . urlencode($msg->sender->name),
                                   ],
                               ];
                           });

        return response()->json(['status' => 'success', 'data' => $messages]);
    }

    /**
     * Gửi tin nhắn text trong nhóm
     */
    public function sendMessage(Request $request, $groupId)
    {
        $userId = Auth::id();

        $isMember = GroupMember::where('group_id', $groupId)
                               ->where('user_id', $userId)
                               ->exists();

        if (!$isMember) {
            return response()->json(['status' => 'error', 'message' => 'Không có quyền'], 403);
        }

        $request->validate([
            'content' => 'required|string|max:5000',
        ]);

        $message = Message::create([
            'sender_id'  => $userId,
            'receiver_id'=> null,
            'group_id'   => $groupId,
            'content'    => $request->content,
            'type'       => 'text',
            'is_read'    => false,
        ]);

        broadcast(new GroupMessageSent($message));

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'         => $message->id,
                'group_id'   => $message->group_id,
                'sender_id'  => $message->sender_id,
                'content'    => $message->content,
                'type'       => $message->type,
                'created_at' => $message->created_at,
                'sender' => [
                    'id'     => Auth::user()->id,
                    'name'   => Auth::user()->name,
                    'avatar' => Auth::user()->avatar
                        ? asset('storage/' . Auth::user()->avatar)
                        : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name),
                ],
            ],
        ]);
    }

    /**
     * Gửi file (ảnh/video) trong nhóm
     */
    public function sendFile(Request $request, $groupId)
    {
        $userId = Auth::id();

        $isMember = GroupMember::where('group_id', $groupId)
                               ->where('user_id', $userId)
                               ->exists();

        if (!$isMember) {
            return response()->json(['status' => 'error', 'message' => 'Không có quyền'], 403);
        }

        $request->validate([
            'file' => 'required|file|max:51200',
        ]);

        $file     = $request->file('file');
        $mime     = $file->getMimeType();
        $fileName = $file->getClientOriginalName();
        $fileSize = $file->getSize();
        $type     = str_starts_with($mime, 'image/') ? 'image' : (str_starts_with($mime, 'video/') ? 'video' : 'file');
        $path     = $file->store('messages', 'public');

        $message = Message::create([
            'sender_id'   => $userId,
            'receiver_id' => null,
            'group_id'    => $groupId,
            'content'     => null,
            'type'        => $type,
            'file_path'   => $path,
            'file_name'   => $fileName,
            'file_size'   => $fileSize,
            'is_read'     => false,
        ]);

        broadcast(new GroupMessageSent($message));

        return response()->json([
            'status' => 'success',
            'data'   => array_merge($message->toArray(), [
                'file_url' => url('/media/' . $path),
                'sender' => [
                    'id'     => Auth::user()->id,
                    'name'   => Auth::user()->name,
                    'avatar' => Auth::user()->avatar
                        ? asset('storage/' . Auth::user()->avatar)
                        : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name),
                ],
            ]),
        ]);
    }

    /**
     * Lấy danh sách thành viên của nhóm
     */
    public function members($groupId)
    {
        $group = Group::with('members')->findOrFail($groupId);
        return response()->json(['status' => 'success', 'data' => $group->members]);
    }
}
