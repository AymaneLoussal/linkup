<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'profile_photo',
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function sentRequests(){
        return $this->hasMany(\App\Models\FriendRequest::class, 'sender_id');
    }
    public function receivedRequests(){
        return $this->hasMany(\App\Models\FriendRequest::class, 'receiver_id');
    }

    public function friendStatusWith($userId)
    {
        $me = $this->id;

        // Friends (accepted requests)
        if (
            \App\Models\FriendRequest::where(function ($q) use ($me, $userId) {
                $q->where('sender_id', $me)
                    ->where('receiver_id', $userId)
                    ->where('status', 'accepted');
            })->orWhere(function ($q) use ($me, $userId) {
                $q->where('sender_id', $userId)
                    ->where('receiver_id', $me)
                    ->where('status', 'accepted');
            })->exists()
        ) {
            return 'friends';
        }

        // Sent (pending requests you sent)
        if (
            \App\Models\FriendRequest::where('sender_id', $me)
                ->where('receiver_id', $userId)
                ->where('status', 'pending')
                ->exists()
        ) {
            return 'sent';
        }

        // Received (pending requests you received)
        if (
            \App\Models\FriendRequest::where('sender_id', $userId)
                ->where('receiver_id', $me)
                ->where('status', 'pending')
                ->exists()
        ) {
            return 'received';
        }

        return 'none';
    }
    /**
     * The pending friend request this user received from $userId, if any.
     */
    public function pendingRequestFrom($userId): ?FriendRequest
    {
        return $this->receivedRequests()
            ->where('sender_id', $userId)
            ->where('status', 'pending')
            ->first();
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }
    public function friendsIds()
    {
        return \App\Models\FriendRequest::where(function ($q) {
            $q->where('sender_id', $this->id)
                ->where('status', 'accepted');
        })
            ->orWhere(function ($q) {
                $q->where('receiver_id', $this->id)
                    ->where('status', 'accepted');
            })
            ->get()
            ->map(function ($request) {
                return $request->sender_id == $this->id
                    ? $request->receiver_id
                    : $request->sender_id;
            });
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }



}
