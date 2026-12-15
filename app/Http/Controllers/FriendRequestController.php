<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FriendRequest;
use App\Models\User;
use Illuminate\Http\Request;

class FriendRequestController extends Controller
{
    //
    public function send(User $user){
        $me = auth()->id();
        if($me == $user->id){
            return back();
        }

        // They already asked us: sending back means yes.
        $incoming = FriendRequest::where('sender_id', $user->id)
            ->where('receiver_id', $me)
            ->first();
        if ($incoming && $incoming->status !== 'declined') {
            $incoming->update(['status' => 'accepted']);
            return back()->with('status', "You and {$user->name} are now friends.");
        }

        $outgoing = FriendRequest::firstOrCreate([
            'sender_id' => $me,
            'receiver_id' => $user->id,
        ]);
        // Allow asking again after an earlier request was declined.
        if ($outgoing->status === 'declined') {
            $outgoing->update(['status' => 'pending']);
        }

        return back()->with('status', "Friend request sent to {$user->name}.");
    }
    public function accept(FriendRequest $request){
        if($request->receiver_id != auth()->id()){
            abort(403);
        }
        $request->update(['status' => 'accepted']);
        return back()->with('status', "You and {$request->sender->name} are now friends.");
    }

    public function decline(FriendRequest $request){
        if($request->receiver_id != auth()->id()){
            abort(403);
        }
        $request->update(['status' => 'declined']);
        return back()->with('status', 'Request declined.');
    }

}
