<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;
    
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

    public static function add(int $sender_id, int $reciever_id, string $message, string $type)
    {
        return static::insertGetId([
            'sender_id' => $sender_id,
            'reciever_id' => $reciever_id,
            'content' => $message,
            'type' => $type
        ]);
    }

    public static function getAll(int $id)
    {
        return static::where('sender_id', $id)
            ->orWhere('reciever_id', $id)
            ->get();
    }
    
}
