<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\JWTAuthController;
use App\Http\Controllers\LikesController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\JWTMiddleware;

Route::prefix('v1')->group(function(){

    //Handle Auth
    Route::post('register', [JWTAuthController::class, 'register']);
    Route::post('login', [JWTAuthController::class, 'login']);


    //menghandle post
    Route::middleware(JWTMiddleware::class)->prefix('post')->group(function(){
        Route::get('/', [PostsController::class, 'index']);
        Route::post('/', [PostsController::class, 'store']);
        Route::get('{id}', [PostsController::class, 'show']);
        Route::put('{id}', [PostsController::class, 'update']);
        Route::delete('{id}', [PostsController::class, 'destroy']);
    });

    //handle comment
    Route::middleware(JWTMiddleware::class)->prefix('comments')->group(function(){
        Route::post('/', [CommentsController::class, 'store']);
        Route::delete('{id}', [CommentsController::class, 'destroy']);
    });

    //handle like
    Route::middleware(JWTMiddleware::class)->prefix('likes')->group(function(){
        Route::post('/', [LikesController::class, 'store']);
        // Route::put('{id}', [LikesController::class, 'update']);
        Route::delete('{id}', [LikesController::class, 'destroy']);
    });

     //handle message
     Route::middleware(JWTMiddleware::class)->prefix('messages')->group(function(){
        Route::post('/', [MessagesController::class, 'store']);
        Route::get('{id}', [MessagesController::class, 'show']);
        Route::get('getAll/{user_id}', [MessagesController::class, 'getByUserId']);
        Route::delete('{id}', [MessagesController::class, 'destroy']);
    });
});
