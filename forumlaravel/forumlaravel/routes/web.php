<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/* VIEW ROUTES */
Route::get('/', [Controller::class, 'index']);
Route::get('/registration', [Controller::class, 'registration']);
Route::get('/auth', [Controller::class, 'auth']);
Route::get('/info', [Controller::class, 'info']);
Route::get('/themes', [Controller::class, 'themes']);
Route::get('/createtheme', [Controller::class,'create_theme']);
Route::get('/theme/{theme_id}', [Controller::class,'theme']);
Route::get('/themes/sort', [ThemeController::class,'sort_filter']);

/* AUTH ROUTES */
Route::post('/signup/valid',[UserController::class, 'signup_valid']);
Route::post('/signin/valid', [UserController::class, 'signin_valid']);
Route::get('/signout', [UserController::class, 'signout']);

/* CREATE ROUTES */
Route::post('/theme/create', [ThemeController::class,'create']);
Route::get('/theme/{theme_id}/comment', [CommentController::class,'create']);


