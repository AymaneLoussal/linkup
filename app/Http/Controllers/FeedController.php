<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class FeedController extends Controller
{
    //
    public function index()
    {
        $user = auth()->user();

        $friendIds = $user->friendsIds();

        $posts = Post::with(['user', 'likes', 'comments.user'])
            ->whereIn('user_id', $friendIds)
            ->orWhere('user_id', $user->id) // include my posts
            ->orderBy('created_at', 'desc')
            ->get();

        return view('feed.index', compact('posts'));
    }
}
