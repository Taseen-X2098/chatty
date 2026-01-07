<?php

namespace App\helpers;

use App\helpers\SimpleImage;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class UploadImage {
    public function __construct(int $id, $file)
    {
        $tmp_name = $file->path();
        $ext = $file->extension();
        $file_name = time().'.'.$ext;

        SimpleImage::load($tmp_name)
            ->resizeToWidth(400)
            ->save();

        $file->storePubliclyAs('public/profiles/', $file_name);
        
        $prev_profile_picture = User::getProfilePicture($id);

        Storage::delete("public/profiles/$prev_profile_picture");

        $w_file = fopen('dump.json', 'w');
        fwrite($w_file, json_encode($prev_profile_picture));

        User::addProfilePicture($id, $file_name);
    }
}
/**
 * message: "SQLSTATE[HY000]: 
 * General error:
 *  9001 Max connect timeout reached while reaching hostgroup 1010 after 10000ms 
 * (SQL: select * from `users` where `id` = 2 limit 1)"

 */