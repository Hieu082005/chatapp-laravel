<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Friend;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FriendController extends Controller
{
    /**
     * Tìm kiếm người dùng
     */
    public function search(Request $request)
    {
        $query = $request->q;
        $currentUser = Auth::user();

        if (!$query) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nhập từ khóa...'
            ]);
        }

        $users = User::where('id', '!=', $currentUser->id)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'email', 'avatar', 'bio']);

        $results = $users->map(function ($user) use ($currentUser) {
            $friend = Friend::where(function ($q) use ($currentUser, $user) {
                    $q->where('user_id', $currentUser->id)
                      ->where('friend_id', $user->id);
                })
                ->orWhere(function ($q) use ($currentUser, $user) {
                    $q->where('user_id', $user->id)
                      ->where('friend_id', $currentUser->id);
                })
                ->first();

            $status = 'none';

            if ($friend) {
                if ($friend->status === 'accepted') {
                    $status = 'accepted';
                } else {
                    $status = $friend->user_id == $currentUser->id
                        ? 'pending_sent'
                        : 'pending_received';
                }
            }

            return [
                'info' => $user,
                'relationship' => $status,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $results,
        ]);
    }

    /**
     * Gửi lời mời kết bạn
     */
    public function sendRequest(Request $request)
    {
        $friendId = $request->friend_id;
        $userId = Auth::id();

        if (!$friendId || $friendId == $userId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Người dùng không hợp lệ!'
            ]);
        }

        $exists = Friend::where(function ($q) use ($userId, $friendId) {
                $q->where('user_id', $userId)
                  ->where('friend_id', $friendId);
            })
            ->orWhere(function ($q) use ($userId, $friendId) {
                $q->where('user_id', $friendId)
                  ->where('friend_id', $userId);
            })
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 'error',
                'message' => 'Đã tồn tại yêu cầu hoặc đã là bạn bè!'
            ]);
        }

        Friend::create([
            'user_id' => $userId,
            'friend_id' => $friendId,
            'status' => 'pending',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Đã gửi lời mời kết bạn!',
        ]);
    }

    /**
     * Chấp nhận lời mời kết bạn
     */
    public function acceptRequest(Request $request)
    {
        $senderId = $request->sender_id;

        $friendship = Friend::where('user_id', $senderId)
            ->where('friend_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if (!$friendship) {
            return response()->json([
                'status' => 'error',
                'message' => 'Không tìm thấy lời mời phù hợp!',
            ]);
        }

        $friendship->update([
            'status' => 'accepted',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Hai bạn đã trở thành bạn bè!',
        ]);
    }

    /**
     * Hủy kết bạn hoặc từ chối lời mời
     */
    public function removeFriend(Request $request)
    {
        $friendId = $request->friend_id;
        $userId = Auth::id();

        $deleted = Friend::where(function ($q) use ($userId, $friendId) {
                $q->where('user_id', $userId)
                  ->where('friend_id', $friendId);
            })
            ->orWhere(function ($q) use ($userId, $friendId) {
                $q->where('user_id', $friendId)
                  ->where('friend_id', $userId);
            })
            ->delete();

        if ($deleted) {
            return response()->json([
                'status' => 'success',
                'message' => 'Thao tác thành công!',
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Có lỗi xảy ra!',
        ]);
    }

    /**
     * Danh sách lời mời đang chờ
     */
    public function getPendingRequests()
    {
        $requests = Friend::where('friend_id', Auth::id())
            ->where('status', 'pending')
            ->with('user:id,name,avatar')
            ->get();

        return response()->json($requests);
    }

    /**
     * Dữ liệu danh bạ: bạn bè, lời mời, nhóm
     */
    public function getAddressBookData()
    {
        $currentUser = Auth::user();

        /**
         * Lời mời kết bạn
         */
        $requests = Friend::where('friend_id', $currentUser->id)
            ->where('status', 'pending')
            ->with('user:id,name,avatar,email')
            ->get();

        /**
         * Danh sách bạn bè
         */
        $friends = Friend::where(function ($q) use ($currentUser) {
                $q->where('user_id', $currentUser->id)
                  ->orWhere('friend_id', $currentUser->id);
            })
            ->where('status', 'accepted')
            ->with([
                'user:id,name,email,avatar,bio,is_online,last_seen',
                'friend:id,name,email,avatar,bio,is_online,last_seen',
            ])
            ->get()
            ->map(function ($friendRow) use ($currentUser) {
                return $friendRow->user_id == $currentUser->id
                    ? $friendRow->friend
                    : $friendRow->user;
            })
            ->filter()
            ->sortBy('name')
            ->values();

        /**
         * Danh sách nhóm user đang ở trong đó
         */
        $groups = Group::whereHas('members', function ($q) use ($currentUser) {
                $q->where('users.id', $currentUser->id);
            })
            ->withCount('members')
            ->with('creator:id,name,avatar')
            ->orderByDesc('updated_at')
            ->get()
            ->map(function ($group) {
                return [
                    'id' => $group->id,
                    'name' => $group->name,
                    'avatar' => $group->avatar,
                    'description' => $group->description,
                    'created_by' => $group->created_by,
                    'creator' => $group->creator,
                    'members_count' => $group->members_count,
                    'created_at' => $group->created_at,
                    'updated_at' => $group->updated_at,
                ];
            })
            ->values();

        return response()->json([
            'status' => 'success',
            'requests' => $requests,
            'friends' => $friends,
            'groups' => $groups,
        ]);
    }
}