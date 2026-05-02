<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // basic
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

           // 👇 Thông tin chi tiết cho Chat & Profile
            $table->string('avatar')->nullable();              // Ảnh đại diện
            $table->string('cover')->nullable();
            $table->string('bio')->nullable();                 // Tiểu sử/Mô tả cá nhân
            $table->string('gender')->nullable();              // Giới tính (Nam/Nữ/Khác)
            $table->date('birthday')->nullable();              // Ngày sinh
            // Trạng thái hoạt động
            $table->boolean('is_online')->default(false);      // Trạng thái online
            $table->timestamp('last_seen')->nullable();

            // system
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};