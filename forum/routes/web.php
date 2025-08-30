<?php
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostDecController;
use App\Http\Controllers\PostUserController;
use App\Http\Controllers\CreateSubjectController;
use App\Http\Controllers\CreatePostController;

use Illuminate\Support\Facades\Route;


Route::get('/', [IndexController::class, 'index']);
Route::get('/post/{id}', [IndexController::class, 'showPosts']);
Route::get('/postdesc/{id}', [PostController::class, 'showPosts']);
Route::get('/subject_user', [PostUserController::class, 'userPosts']);
Route::get('/create_subject', [CreateSubjectController::class, 'create_subject']);
Route::get('/signin', [UserController::class, 'signin']);
Route::get('/signup', [UserController::class, 'signup']);
Route::get('/signout', [UserController::class, 'signout']);
Route::get('/create_post', [CreatePostController::class, 'create_post']);
Route::get('/editprofile', [UserController::class, 'editprofile']);
Route::post('/signup/valid', [UserController::class, 'signup_valid']);
Route::post('/signin/valid', [UserController::class, 'signin_valid']);
Route::post('/subject/valid', [CreateSubjectController::class, 'subject_valid']);
Route::post('/post/valid', [CreatePostController::class, 'post_valid']);
Route::post('/editprofile/valid', [UserController::class, 'editprofile_valid']);
