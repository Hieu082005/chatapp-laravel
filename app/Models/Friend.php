<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Friend extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'friend_id', 'status'];

    // Liên kết ngược lại để biết record này thuộc về User nào
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Liên kết để biết ai là người được kết bạn
    public function friend()
    {
        return $this->belongsTo(User::class, 'friend_id');
    }

    /**
     * Scope để lọc nhanh danh sách bạn bè đã đồng ý
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }
}