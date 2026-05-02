<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Friend;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FriendController extends Controller
{
    /**
     * 1. Tìm kiếm người dùng và phân loại trạng thái quan hệ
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

        // Tìm tất cả user khớp tên/email trừ bản thân
        $users = User::where('id', '!=', $currentUser->id)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                ->orWhere('email', 'like', "%$query%");
            })
            ->limit(10)
            ->get(['id', 'name', 'email', 'avatar', 'bio']);

        // Map lại để xác định mình là người gửi hay người nhận lời mời
        $results = $users->map(function($user) use ($currentUser) {
    $friend = Friend::where(function($q) use ($currentUser, $user) {
        $q->where('user_id', $currentUser->id)->where('friend_id', $user->id);
    })->orWhere(function($q) use ($currentUser, $user) {
        $q->where('user_id', $user->id)->where('friend_id', $currentUser->id);
    })->first();

    $status = 'none';
    if ($friend) {
        if ($friend->status === 'accepted') {
            $status = 'accepted';
        } else {
            // Xác định vai trò: mình gửi (sent) hay mình nhận (received)
            $status = ($friend->user_id == $currentUser->id) ? 'pending_sent' : 'pending_received';
        }
    }

    return [
        'info' => $user,
        'relationship' => $status // Trả về 'pending_sent' hoặc 'pending_received'
    ];
});

        return response()->json([
            'status' => 'success',
            'data' => $results
        ]);
    }

    /**
     * 2. Gửi lời mời kết bạn
     */
    public function sendRequest(Request $request)
    {
        $friendId = $request->friend_id;
        $userId = Auth::id();

        $exists = Friend::where(function($q) use ($userId, $friendId) {
            $q->where('user_id', $userId)->where('friend_id', $friendId);
        })->orWhere(function($q) use ($userId, $friendId) {
            $q->where('user_id', $friendId)->where('friend_id', $userId);
        })->exists();

        if ($exists) {
            return response()->json(['status' => 'error', 'message' => 'Đã tồn tại yêu cầu hoặc đã là bạn bè!']);
        }

        Friend::create([
            'user_id' => $userId,
            'friend_id' => $friendId,
            'status' => 'pending'
        ]);

        return response()->json(['status' => 'success', 'message' => 'Đã gửi lời mời kết bạn!']);
    }

    /**
     * 3. Chấp nhận lời mời kết bạn
     */
    public function acceptRequest(Request $request)
    {
        // sender_id là người đã gửi lời mời (user_id trong table friends)
        $friendship = Friend::where('user_id', $request->sender_id)
                            ->where('friend_id', Auth::id())
                            ->where('status', 'pending')
                            ->first();

        if ($friendship) {
            $friendship->update(['status' => 'accepted']);
            return response()->json(['status' => 'success', 'message' => 'Hai bạn đã trở thành bạn bè!']);
        }

        return response()->json(['status' => 'error', 'message' => 'Không tìm thấy lời mời phù hợp!']);
    }

    /**
     * 4. Hủy kết bạn hoặc từ chối yêu cầu
     */
    public function removeFriend(Request $request)
    {
        $friendId = $request->friend_id;
        $userId = Auth::id();

        $deleted = Friend::where(function($q) use ($userId, $friendId) {
            $q->where('user_id', $userId)->where('friend_id', $friendId);
        })->orWhere(function($q) use ($userId, $friendId) {
            $q->where('user_id', $friendId)->where('friend_id', $userId);
        })->delete();

        if ($deleted) {
            return response()->json(['status' => 'success', 'message' => 'Thao tác thành công!']);
        }

        return response()->json(['status' => 'error', 'message' => 'Có lỗi xảy ra!']);
    }

    /**
     * 5. Danh sách lời mời đang chờ (Để hiện notification)
     */
    public function getPendingRequests()
    {
        // Lấy các lời mời mà friend_id là mình
        $requests = Friend::where('friend_id', Auth::id())
                          ->where('status', 'pending')
                          ->with('user:id,name,avatar')
                          ->get();
                          
        return response()->json($requests);
    }
    /**
     *6. Lấy toàn bộ dữ liệu cho trang Danh bạ (Bạn bè, Lời mời, Nhóm)
     */
    public function getAddressBookData()
    {
        $currentUser = Auth::user();

        // 1. Lấy lời mời kết bạn ĐẾN (chưa duyệt)
        $requests = Friend::where('friend_id', $currentUser->id)
            ->where('status', 'pending')
            ->with('user:id,name,avatar,email')
            ->get();

        // 2. Lấy danh sách bạn bè (đã accepted)
        $friends = Friend::where(function($q) use ($currentUser) {
                $q->where('user_id', $currentUser->id)->orWhere('friend_id', $currentUser->id);
            })
            ->where('status', 'accepted')
            ->get()
            ->map(function($f) use ($currentUser) {
                return $f->user_id == $currentUser->id ? $f->friend : $f->user;
            })->sortBy('name')->values();

        // 3. Lấy danh sách nhóm (Giả sử ông đã có bảng groups và group_members)
        // $groups = $currentUser->groups()->get(); 

        return response()->json([
            'status' => 'success',
            'requests' => $requests,
            'friends' => $friends,
            'groups' => [] // Tạm thời để trống nếu ông chưa làm table Group
        ]);
    }
}