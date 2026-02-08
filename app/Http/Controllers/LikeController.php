<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Like;

    //


    class LikeController extends Controller
    {
        public function toggle(Post $post)
        {
            $user = auth()->user();

            $like = $post->likes()->where('user_id', $user->id)->first();

            if ($like) {
                $like->delete();
            } else {
                $post->likes()->create([
                    'user_id' => $user->id
                ]);
            }

            return back();
        }
    }


