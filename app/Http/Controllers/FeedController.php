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
            ->whereIn('user_id', $friendIds->push($user->id)) // friends + my own posts
            ->latest()
            ->get();

        return view('feed.index', compact('posts'));
    }
}
