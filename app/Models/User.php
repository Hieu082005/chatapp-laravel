<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',

        // Profile
        'avatar',
        'cover',
        'bio',
        'gender',
        'birthday',

        // Online
        'is_online',
        'last_seen',

        // Admin
        'role',
        'is_banned',
        'banned_at',
        'ban_reason',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',

            'birthday' => 'date',
            'last_seen' => 'datetime',
            'banned_at' => 'datetime',

            'is_online' => 'boolean',
            'is_banned' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBanned(): bool
    {
        return $this->is_banned;
    }

    /*
    |--------------------------------------------------------------------------
    | CHAT & MESSAGE
    |--------------------------------------------------------------------------
    */

    /**
     * Đếm số tin nhắn chưa đọc từ 1 user
     */
    public function unreadMessagesCountFrom($senderId)
    {
        return Message::where('sender_id', $senderId)
            ->where('receiver_id', $this->id)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Lấy tin nhắn cuối cùng với 1 user
     */
    public function lastMessageWith($otherUserId)
    {
        return Message::where(function ($q) use ($otherUserId) {
            $q->where('sender_id', $this->id)
              ->where('receiver_id', $otherUserId);
        })
        ->orWhere(function ($q) use ($otherUserId) {
            $q->where('sender_id', $otherUserId)
              ->where('receiver_id', $this->id);
        })
        ->orderBy('created_at', 'desc')
        ->first();
    }

    /**
     * Accessor latest message
     */
    public function getLatestMessageAttribute()
    {
        if (!auth()->check()) {
            return null;
        }

        return $this->lastMessageWith(auth()->id());
    }

    /*
    |--------------------------------------------------------------------------
    | FRIENDS
    |--------------------------------------------------------------------------
    */

    /**
     * Danh sách bạn bè
     */
    public function getFriendsAttribute()
    {
        $friendships = Friend::where('status', 'accepted')
            ->where(function ($query) {
                $query->where('user_id', $this->id)
                    ->orWhere('friend_id', $this->id);
            })
            ->get();

        $friendIds = $friendships->map(function ($friendship) {
            return $friendship->user_id == $this->id
                ? $friendship->friend_id
                : $friendship->user_id;
        });

        return User::whereIn('id', $friendIds)->get();
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    /**
     * Trạng thái hoạt động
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