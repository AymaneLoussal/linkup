<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function search(Request $request)
    {
        $query = trim((string) $request->input('q', ''));
        $me = auth()->id();

        if ($query === '') {
            return view('dashboard', ['users' => collect(), 'query' => '']);
        }

        // whereLike is case-insensitive on Postgres, MySQL and SQLite alike.
        $users = User::whereLike('username', '%'.addcslashes($query, '%_\\').'%')
            ->where('id', '!=', $me)
            ->limit(10)
            ->get()
            ->map(function ($user) {
                $user->friend_status = auth()->user()
                    ->friendStatusWith($user->id);
                $user->pending_request = $user->friend_status === 'received'
                    ? auth()->user()->pendingRequestFrom($user->id)
                    : null;
                return $user;
            });

        return view('dashboard', compact('users', 'query'));
    }
}
