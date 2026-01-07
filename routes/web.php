<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::view('/', 'welcome');
Route::get('/vue', fn() => file_get_contents('http://localhost:8080/'));

Route::post('/add-profile-picture', [ProfileController::class, 'addProfilePicture']);

Route::get('/profile/{id}', [ProfileController::class, 'get']);

Route::post('/add-friend', [FriendController::class, 'add']);
Route::post('/accept-request', [FriendController::class, 'accept']);
Route::post('/cancel-request', [FriendController::class, 'cancel']);
Route::post('/remove-friend', [FriendController::class, 'remove']);
Route::post('/friend-requests', [FriendController::class, 'getRequests']);

Route::post('/chat', [ChatController::class, 'send']);
Route::post('/chat-image', [ChatController::class, 'sendImage']);
Route::post('/messages', [ChatController::class, 'getAll']);

// APIs
Route::get('/profile-api/{id?}', [ProfileController::class, 'getApi']);
Route::get('search/{term?}', [ProfileController::class, 'search']);

Route::post('/test', function (Request $request) {
    return $request->all();
});

Route::get('/run-migrations', function () {
    return Artisan::call('migrate', ["--force" => true ]);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
