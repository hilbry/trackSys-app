<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\userController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $posts = [];
    if (auth()-> check()){
        $posts = auth()-> user()-> usersCoolPosts()-> latest()-> get();
    }
// $posts = Post::where('user_id', auth() ->id())->get();
    return view('home', ['posts' => $posts]);
});


Route::post('/register', [userController::class, 'register']);
Route::post('/logout',[userController::class, 'logout']);
Route::post('/login',[userController::class, 'login']);

//blog post related root
Route::post('/create-post',[PostController::class, 'createPost']);
Route::get('/edit-post/{post}', [PostController::class, 'showEditScreen']);
Route::put('/edit-post/{post}', [PostController::class, 'actuallyUpdatePost']);
Route::delete('/delete-post/{post}', [PostController::class, 'deletePost']);