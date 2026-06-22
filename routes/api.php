<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CommentController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//no token needed
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


//token needed
Route::middleware('auth:sanctum')->group(function () {
    
    //posts routes
    Route::get('/posts', [PostController::class, 'index']);
    //publish post
    Route::post('/posts', [PostController::class, 'store']);
    //update post
    Route::post('/posts/{id}', [PostController::class, 'update']);

    Route::delete('/posts/{id}', [PostController::class, 'destroy']);
    // get user posts
    Route::get('/my-posts', [PostController::class, 'userPosts']);
    // get single post with comments and user info
    Route::get('/posts/{id}', [PostController::class, 'getSinglePostWithComments']);

    // comments routes
 //{

    //add comment to post
   Route::post('/posts/{post_id}/comments', [CommentController::class, 'store']);
   //delete
    Route::delete('/comments/{id}', [CommentController::class, 'destroy']);

    Route::post('auth/update-avatar', [AuthController::class, 'updateAvatar']);


   //}


 // like/unlike route
 Route::post('/posts/{postId}/like', [PostController::class, 'toggleLike']);

    // logout route
    Route::post('/logout', [AuthController::class, 'logout']);
});