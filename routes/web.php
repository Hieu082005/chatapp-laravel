<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FriendController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\GroupController;

Route::get('/', function () {
    return view('welcome');
});

// === SERVE FILE TỪ STORAGE (fix lỗi 403 symlink trên Windows) ===
Route::get('/media/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!file_exists($fullPath)) abort(404);
    return response()->file($fullPath);
})->where('path', '.*');

Route::middleware(['auth'])->group(function () {
    // Trang chat chính
    Route::get('/chat', function () {
        return view('chat');
    })->name('chat');

    // Profile
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // === TIN NHẮN 1-1 ===
    Route::get('/messages/{receiverId}', [MessageController::class, 'fetchMessages']);
    Route::post('/messages/send', [MessageController::class, 'sendMessage'])->name('messages.send');
    Route::post('/messages/send-file', [MessageController::class, 'sendFile'])->name('messages.send-file');
    Route::post('/messages/mark-read/{senderId}', [MessageController::class, 'markRead'])->name('messages.mark-read');

    // === NHÓM CHAT ===
    Route::prefix('groups')->group(function () {
        Route::get('/', [GroupController::class, 'myGroups'])->name('groups.index');
        Route::post('/', [GroupController::class, 'create'])->name('groups.create');
        Route::get('/{groupId}/messages', [GroupController::class, 'fetchMessages'])->name('groups.messages');
        Route::post('/{groupId}/messages/send', [GroupController::class, 'sendMessage'])->name('groups.send');
        Route::post('/{groupId}/messages/send-file', [GroupController::class, 'sendFile'])->name('groups.send-file');
        Route::get('/{groupId}/members', [GroupController::class, 'members'])->name('groups.members');
    });

    // === BẠN BÈ ===
    Route::prefix('friends')->group(function () {
        Route::get('/search', [FriendController::class, 'search'])->name('friends.search');
        Route::post('/send-request', [FriendController::class, 'sendRequest'])->name('friends.send');
        Route::post('/accept-request', [FriendController::class, 'acceptRequest'])->name('friends.accept');
        Route::get('/pending', [FriendController::class, 'getPendingRequests'])->name('friends.pending');
        Route::get('/address-book-data', [FriendController::class, 'getAddressBookData'])->name('friends.address-book');
    });
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

require __DIR__.'/auth.php';