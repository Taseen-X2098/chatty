<?php

namespace App\Http\Controllers;

use App\Models\Friend;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FriendController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function add(Request $request)
    {
        $user_id = Auth::id();
        $request->validate(['friend_id' => 'required']);
        $friend_id = $request->friend_id;
        $friendship = Friend::relation($user_id, $friend_id);
        if($user_id !== $friend_id && $friendship == null)
            Friend::add($user_id, $request->friend_id);
    }

    public function remove(Request $request)
    {
        $request->validate(['friend_id' => 'required']);
        return Friend::remove(Auth::id(), $request->friend_id);
    }

    public function accept(Request $request)
    {
        $request->validate(['friend_id' => 'required']);
        return Friend::accept(Auth::id(), $request->friend_id);
    }

    public function cancel(Request $request)
    {
        $request->validate(['friend_id' => 'required']);
        return Friend::cancel(Auth::id(), $request->friend_id);
    }

    public function getRequests()
    {
        $user_id = Auth::id();
        if(!$user_id) abort(401);
        return Friend::getRequests($user_id);
    }
}
