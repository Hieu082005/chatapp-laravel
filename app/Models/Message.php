<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'group_id',
        'content',
        'type', // text, image, video, file...
        'file_path',
        'file_name',
        'file_size',
        'is_read'
    ];

    /**
     * Tự động ép kiểu dữ liệu khi lấy từ Database
     */
    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Quan hệ: Tin nhắn thuộc về một người gửi
     */
    /**
     * Quan hệ: Tin nhắn thuộc về nhóm
     */
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Quan hệ: Tin nhắn thuộc về một người nhận
     */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Helper: Kiểm tra xem tin nhắn này có phải do người dùng hiện tại gửi không
     */
    public function isMine()
    {
        return $this->sender_id === auth()->id();
    }

    /**
     * Scope: Lấy các tin nhắn chưa đọc
     * Cách dùng: Message::unread()->get();
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope: Lấy toàn bộ hội thoại giữa 2 người dùng
     * Cách dùng: Message::betweenUsers($id1, $id2)->orderBy('created_at')->get();
     */
    public function scopeBetweenUsers($query, $user1, $user2)
    {
        return $query->where(function ($q) use ($user1, $user2) {
            $q->where('sender_id', $user1)->where('receiver_id', $user2);
        })->orWhere(function ($q) use ($user1, $user2) {
            $q->where('sender_id', $user2)->where('receiver_id', $user1);
        });
    }
}