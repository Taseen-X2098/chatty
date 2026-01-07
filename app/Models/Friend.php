<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Friend extends Model
{
    use HasFactory;
    public $timestamps = false;
    public static function _relation($user_id, $friend_id)
    {
        return static::
            where(function($query) use ($user_id, $friend_id){
                $query->where('sender_id', $user_id)->where('reciever_id', $friend_id);
            })
            ->orWhere(function($query) use ($user_id, $friend_id){
                $query->where('sender_id', $friend_id)->Where('reciever_id', $user_id);
            });
    }

    public static function getRequests(int $id)
    {

        return static::selectRaw('`sender_id` as id, `users`.`name`, `users`.`profile_picture`, `status` as friendship')
            ->join('users', 'users.id', '=', 'friends.sender_id')
            ->where('reciever_id', $id)
            ->where('status', 'pending')
            ->get();
    }
    
    public static function relation($user_id, $friend_id)
    {
        $relation = static::_relation($user_id, $friend_id)->pluck('status');
        if(isset($relation[0])) return $relation[0];
    }
    
    public static function add($user_id, $friend_id)
    {
        return static::insertGetId([
            'sender_id' => $user_id, 
            'reciever_id' => $friend_id
        ]);
    }
    
    public static function remove($user_id, $friend_id)
    {
        return static::_relation($user_id, $friend_id)
            ->delete();
    }
    
    public static function accept($user_id, $friend_id)
    {
        return static::_relation($user_id, $friend_id)
            ->update(['status' => 'accepted']);
    }  

    public static function cancel($user_id, $friend_id)
    {
        return static::where(function($query) use ($user_id, $friend_id){
            $query
                ->where(function($query) use ($user_id, $friend_id){
                    $query->where('sender_id', $user_id)->where('reciever_id', $friend_id);
                })
                ->orWhere(function($query) use ($user_id, $friend_id){
                    $query->where('sender_id', $friend_id)->Where('reciever_id', $user_id);
                });
        })
            ->where('status', 'pending')
            ->delete();
    }

    public static function hasRoom($userId, $roomId)
    {
        return static::where('friendship_id', $roomId)
            ->where(function($query) use ($userId){
                $query->where('sender_id', $userId)
                    ->orWhere('reciever_id', $userId);
            })
            ->exists();
    }
    
    public static function getRoom($person1, $person2)
    {
        return static::_relation($person1, $person2)
            ->pluck('friendship_id');
    }
    
}
