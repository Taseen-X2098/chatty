<?php

namespace App\Http\Controllers;

use App\helpers\UploadImage;
use App\Models\User;
use App\Models\Friend;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{

    public function get(int $id)
    {
        $data = $this->getApi($id);
        if(!$data) return abort(404);
        return view('profile', $data);
    }

    public function getApi(int $id = 0)
    {
        if($id === 0) $id = Auth::id();
        $user_id = Auth::id();
        $data = User::getInfoAndFriends($id);
        $data['user']['id'] = $id;
        $data['self'] = $id == $user_id;
        $data['friendship'] = Friend::relation($user_id, $id);
        if(!$data) return abort(404);
        return $data;
    }

    public function search(string $term = '')
    {
        $user_id = Auth::id();

        $select = <<<SQL
        (
            select `status`
            from `friends`
            where 
                (`sender_id` = :user_id_1 && `reciever_id` = `users`.`id`)
                    OR
                (`reciever_id` = :user_id_2 && `sender_id` = `users`.`id`)
        )
        SQL;

        $data = User::selectRaw("`id`, `name`, `profile_picture`, $select as `friendship`", [
            'user_id_1' => $user_id,
            'user_id_2' => $user_id
            ])
            ->whereRaw('id != :id', ['id' => Auth::id()])
            ->orderByRaw(
                <<<SQL
                    CASE 
                        WHEN `name` =    :one THEN 1 
                        WHEN `name` LIKE :two THEN 2 
                        WHEN SUBSTRING(`name`, 0, LENGTH(`name`) - 1) LIKE :three THEN 3 
                        WHEN SUBSTRING(`name`, 1, LENGTH(`name`) - 1) LIKE :four THEN 4 
                        ELSE 5
                    END
                SQL, [
                    'one' => $term,
                    'two' => "%$term%",
                    'three' => "%".substr($term, 0, strlen($term))."%",
                    'four' => "%".substr($term, 1)."%"
                ]
            )
            ->take(20)
            ->get();

        return $data;

    }

    public function addProfilePicture(Request $request)
    {
        $data = $request->validate([
            'image' => 'file | image | mimes:png,jpeg,jpg,gif'
        ]);

        dump($request->all());

        new UploadImage(Auth::id(), $data['image']);
    }

}

