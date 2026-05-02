<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('group_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('groups')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // role: admin | member
            $table->string('role')->default('member');
            $table->timestamps();

            $table->unique(['group_id', 'user_id']); // Mỗi người chỉ vào nhóm 1 lần
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_members');
    }
};
