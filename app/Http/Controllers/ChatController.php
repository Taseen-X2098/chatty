<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Events\ChatEvent;
use Illuminate\Http\Request;
use App\Events\ChatImageEvent;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function send(Request $request)
    {
        $request->validate([
            'reciever_id' => 'required | integer',
            'message' => 'required | string',
            'type' => 'nullable | string',
        ]);
        $request->type ??= 'text';
        $sender_id = Auth::id();
        broadcast(new ChatEvent($sender_id, $request->reciever_id, $request->message, $request->type))->toOthers();
    }

    public function sendImage(Request $request)
    {
        $request->validate([
            'reciever_id' => 'required | integer',
            'image' => 'required | file | mimes:png,jpg,jpeg,gif'
        ]);
        $sender_id = Auth::id();
        broadcast(new ChatImageEvent($sender_id, $request->reciever_id, $request->image))->toOthers();
    }

    public function getAll()
    {
        $user_id = Auth::id();
        if(is_integer($user_id)) {
            return Message::getAll($user_id);
        }else{
            return [];
        }
    }

}
