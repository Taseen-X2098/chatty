<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public static function getInfoAndFriends(int $id)
    {
        return [
            'user' => static::getUser($id),
            'friends' => static::getFriends($id)
        ];
    }

    public static function getUser(int $id)
    {
        return static::select('name', 'email', 'profile_picture')
            ->where('id', $id)
            ->first();
    }

    public static function getFriends(int $id)
    {
        $first = DB::table('friends')
            ->select('friendship_id' ,'id', 'name','profile_picture', 'status')
            ->join('users', 'users.id', '=', 'friends.reciever_id')
            ->where('sender_id', $id);

        $second = DB::table('friends')
            ->select('friendship_id', 'id', 'name','profile_picture', 'status')
            ->join('users', 'users.id', '=', 'friends.sender_id')
            ->where('reciever_id', $id);

        return DB::table($first->union($second))
            ->select('friendship_id', 'id', 'name', 'profile_picture')
            ->where('status', 'accepted')
            ->get();
    }
    
    public static function getProfilePicture($id)
    {
        return static::where('id', $id)
            ->pluck('profile_picture')[0];
    }
    
    public static function addProfilePicture($id, $profile_picture)
    {
        static::where('id', $id)
            ->update(['profile_picture' => $profile_picture]);
    }
}
