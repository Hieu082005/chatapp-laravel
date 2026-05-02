<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // Đường dẫn file đính kèm (ảnh/video)
            $table->string('file_path')->nullable()->after('content');
            // Tên file gốc để hiển thị
            $table->string('file_name')->nullable()->after('file_path');
            // Kích thước file (bytes)
            $table->unsignedBigInteger('file_size')->nullable()->after('file_name');

            // Cho phép content null khi gửi file
            $table->text('content')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'file_name', 'file_size']);
            $table->text('content')->nullable(false)->change();
        });
    }
};
