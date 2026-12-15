<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

use App\Models\User;

Route::get('/dashboard', function () {
    return view('dashboard', [
        'users' => [],
        'query' => '',
    ]);
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/users/search', [\App\Http\Controllers\UserController::class, 'search'])
    ->middleware('auth')
    ->name('users.search');

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});


use App\Http\Controllers\FriendRequestController;

Route::middleware('auth')->group(function () {
    Route::post('/friends/send/{user}', [FriendRequestController::class, 'send'])
        ->name('friends.send');
    Route::post('/friends/accept/{request}', [FriendRequestController::class, 'accept'])
        ->name('friends.accept');
    Route::post('/friends/decline/{request}', [FriendRequestController::class, 'decline'])
        ->name('friends.decline');
});
Route::get('/friends/requests', function () {
    $requests = auth()->user()
        ->receivedRequests()
        ->where('status', 'pending')
        ->get();

    return view('friends.requests', compact('requests'));
})->middleware('auth')->name('friends.requests');

Route::post('/post/{post}/like', [\App\Http\Controllers\LikeController::class, 'toggle'])
    ->middleware('auth')
    ->name('posts.like');

Route::get('/feed', [FeedController::class, 'index'])
    ->middleware('auth')
    ->name('feed');
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
    ->middleware('auth')
    ->name('comments.store');

Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
    ->middleware('auth')
    ->name('comments.destroy');

Route::get('/profile/{user}', [ProfileController::class, 'show'])
    ->name('profile.show');


