<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'avatar', 'description', 'created_by'];

    /**
     * Nhóm được tạo bởi user nào
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Danh sách thành viên (qua pivot table)
     */
    public function members()
    {
        return $this->belongsToMany(User::class, 'group_members', 'group_id', 'user_id')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    /**
     * Bản ghi group_members
     */
    public function groupMembers()
    {
        return $this->hasMany(GroupMember::class);
    }

    /**
     * Tin nhắn trong nhóm
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Tin nhắn cuối cùng của nhóm
     */
    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }
}
