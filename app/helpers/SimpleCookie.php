<?php

namespace App\helpers;

class SimpleCookie{
  static function set($key, $value, $time, $options = null)
  {
    if(is_int($time)){
      $expireTime = $time;
    }elseif(isset($time['seconds'])) {
      $expireTime = time() + $time['seconds'];
    }elseif(isset($time['minutes'])) {
      $expireTime = time() + $time['minutes'] * 60;
    }elseif(isset($time['days'])) {
      $expireTime = time() + $time['days'] * 86400;
    }elseif(isset($time['years'])) {
      $expireTime = time() + $time['years'] * 86400 * 365;
    }else{
      $expireTime = 'session';
    }

    if(!$options) {
      $options = [
        'expires' => $expireTime,
        'httponly' => true,
        'samesite' => 'strict',
        'secure' => env('SSL_CONFIGURED', false)
      ];
    }else{
      $options = ['expires' => $expireTime, ...$options];
    }
    return setcookie($key, $value, $options);
  }

  static function get($key, $default = false)
  {
    return $_COOKIE[$key] ?? $default;
  }
}

