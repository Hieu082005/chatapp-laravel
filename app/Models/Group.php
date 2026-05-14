<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'avatar',
        'description',
        'created_by',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'group_members', 'group_id', 'user_id')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function groupMembers()
    {
        return $this->hasMany(GroupMember::class, 'group_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'group_id');
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class, 'group_id')->latestOfMany();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function hasMember($userId): bool
    {
        return $this->members()
            ->where('users.id', $userId)
            ->exists();
    }

    public function isCreator($userId): bool
    {
        return $this->created_by == $userId;
    }

    public function memberRole($userId): ?string
    {
        $member = $this->members()
            ->where('users.id', $userId)
            ->first();

        return $member?->pivot?->role;
    }
}