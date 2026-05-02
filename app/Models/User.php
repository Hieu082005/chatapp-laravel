<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'avatar', 'cover', 
        'bio', 'gender', 'birthday', 'is_online', 'last_seen'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birthday' => 'date',
            'last_seen' => 'datetime',
            'is_online' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Logic Chat & Tin nhắn
    |--------------------------------------------------------------------------
    */

    /**
     * Đếm số tin nhắn chưa đọc từ một người bạn cụ thể gửi cho mình
     * Quan trọng: Phải trùng tên hàm với cái ông gọi ở file Blade
     */
    public function unreadMessagesCountFrom($senderId)
    {
        return Message::where('sender_id', $senderId)
                      ->where('receiver_id', $this->id)
                      ->where('is_read', false)
                      ->count();
    }

    /**
     * Lấy tin nhắn cuối cùng giữa mình và một người khác
     */
    public function lastMessageWith($otherUserId)
    {
        return Message::where(function($q) use ($otherUserId) {
            $q->where('sender_id', $this->id)->where('receiver_id', $otherUserId);
        })->orWhere(function($q) use ($otherUserId) {
            $q->where('sender_id', $otherUserId)->where('receiver_id', $this->id);
        })->orderBy('created_at', 'desc')->first();
    }

    /**
     * Accessor: Tự động lấy tin nhắn cuối cùng với người đang login
     * Dùng trong Blade: $friend->latest_message
     */
    public function getLatestMessageAttribute()
    {
        return $this->lastMessageWith(auth()->id());
    }

    /*
    |--------------------------------------------------------------------------
    | Logic Bạn bè
    |--------------------------------------------------------------------------
    */

    /**
     * Lấy danh sách bạn bè (những người đã chấp nhận kết bạn)
     * Dùng trong Blade: auth()->user()->friends
     */
    public function getFriendsAttribute()
    {
        $friendships = Friend::where('status', 'accepted')
            ->where(function ($query) {
                $query->where('user_id', $this->id)->orWhere('friend_id', $this->id);
            })->get();

        $friendIds = $friendships->map(fn($f) => $f->user_id === $this->id ? $f->friend_id : $f->user_id);
        
        return User::whereIn('id', $friendIds)->get();
    }
    /**
     * Trả về văn bản trạng thái hoạt động
     */
    public function getStatusTextAttribute()
    {
        if ($this->is_online) {
            return 'Đang hoạt động';
        }

        if (!$this->last_seen) {
            return 'Ngoại tuyến';
        }

        return 'Hoạt động ' . $this->last_seen->diffForHumans();
    }
}