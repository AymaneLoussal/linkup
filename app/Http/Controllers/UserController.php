<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');
        $me = auth()->id();

        // whereLike is case-insensitive on Postgres, MySQL and SQLite alike.
        $users = User::whereLike('username', "%{$query}%")
            ->where('id', '!=', $me)
            ->limit(10)
            ->get()
            ->map(function ($user) {
                $user->friend_status = auth()->user()
                    ->friendStatusWith($user->id);
                return $user;
            });

        return view('dashboard', compact('users', 'query'));
    }
}
