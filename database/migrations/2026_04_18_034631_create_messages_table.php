<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            // ID người gửi
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            // ID người nhận
            $table->foreignId('receiver_id')->constrained('users')->onDelete('cascade');
            
            // Nội dung tin nhắn
            $table->text('content');
            
            // Loại tin nhắn (để sau này ông nâng cấp gửi ảnh, file, icon...)
            $table->string('type')->default('text'); 
            
            // Trạng thái đã xem hay chưa
            $table->boolean('is_read')->default(false);
            
            $table->timestamps();
            
            // Index để truy vấn nhanh hơn khi tin nhắn nhiều lên
            $table->index(['sender_id', 'receiver_id']);
        });
    }
};
