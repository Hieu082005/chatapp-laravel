<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('friends', function (Blueprint $table) {
            $table->id();
            // ID người gửi lời mời
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // ID người nhận lời mời
            $table->foreignId('friend_id')->constrained('users')->onDelete('cascade');
            // Trạng thái: pending (chờ), accepted (bạn bè), blocked (chặn)
            $table->string('status')->default('pending');
            $table->timestamps();

            // Đảm bảo không bị trùng lặp quan hệ
            $table->unique(['user_id', 'friend_id']);
        });
    }
};
