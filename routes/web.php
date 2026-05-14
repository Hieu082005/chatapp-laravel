<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\GroupController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| STORAGE FILES
|--------------------------------------------------------------------------
| Fix lỗi symlink / storage trên Windows
*/

Route::get('/media/{path}', function ($path) {

    $fullPath = storage_path('app/public/' . $path);

    if (!file_exists($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);

})->where('path', '.*');

/*
|--------------------------------------------------------------------------
| AUTH REQUIRED
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | CHAT
    |--------------------------------------------------------------------------
    */

    Route::get('/chat', function () {
        return view('chat');
    })->name('chat');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::post('/profile/update', [ProfileController::class, 'update'])
        ->name('profile.update');

    /*
    |--------------------------------------------------------------------------
    | PRIVATE MESSAGE
    |--------------------------------------------------------------------------
    */

    Route::get('/messages/{receiverId}', [MessageController::class, 'fetchMessages']);

    Route::post('/messages/send', [MessageController::class, 'sendMessage'])
        ->name('messages.send');

    Route::post('/messages/send-file', [MessageController::class, 'sendFile'])
        ->name('messages.send-file');

    Route::post('/messages/mark-read/{senderId}', [MessageController::class, 'markRead'])
        ->name('messages.mark-read');

    /*
    |--------------------------------------------------------------------------
    | GROUP CHAT
    |--------------------------------------------------------------------------
    */

    Route::prefix('groups')->group(function () {

        Route::get('/', [GroupController::class, 'myGroups'])
            ->name('groups.index');

        Route::post('/', [GroupController::class, 'create'])
            ->name('groups.create');

        Route::get('/{groupId}/messages', [GroupController::class, 'fetchMessages'])
            ->name('groups.messages');

        Route::post('/{groupId}/messages/send', [GroupController::class, 'sendMessage'])
            ->name('groups.send');

        Route::post('/{groupId}/messages/send-file', [GroupController::class, 'sendFile'])
            ->name('groups.send-file');

        Route::get('/{groupId}/members', [GroupController::class, 'members'])
            ->name('groups.members');

    });

    /*
    |--------------------------------------------------------------------------
    | FRIENDS
    |--------------------------------------------------------------------------
    */

    Route::prefix('friends')->group(function () {

        Route::get('/search', [FriendController::class, 'search'])
            ->name('friends.search');

        Route::post('/send-request', [FriendController::class, 'sendRequest'])
            ->name('friends.send');

        Route::post('/accept-request', [FriendController::class, 'acceptRequest'])
            ->name('friends.accept');

        Route::get('/pending', [FriendController::class, 'getPendingRequests'])
            ->name('friends.pending');

        Route::get('/address-book-data', [FriendController::class, 'getAddressBookData'])
            ->name('friends.address-book');

    });

});

/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/', function () {

            return '
                <html>
                    <head>
                        <title>Admin Panel</title>

                        <style>
                            body {
                                background: #0f172a;
                                color: white;
                                font-family: Arial;
                                padding: 40px;
                            }

                            .card {
                                background: #1e293b;
                                padding: 20px;
                                border-radius: 12px;
                                margin-top: 20px;
                            }

                            h1 {
                                margin: 0;
                                color: #38bdf8;
                            }
                        </style>
                    </head>

                    <body>

                        <h1>ADMIN PANEL</h1>

                        <div class=\"card\">
                            Xin chào Admin 😎
                        </div>

                    </body>
                </html>
            ';

        })->name('admin.dashboard');

    });

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/login');

})->name('logout');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';