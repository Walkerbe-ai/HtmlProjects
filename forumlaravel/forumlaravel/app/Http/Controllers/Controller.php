<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    public function index(){
//  dd(Theme::all()->countBy('user_id')->sortDesc());

        return view('index', [
            "users"=>User::all(),
            "themes"=>Theme::all()->sortByDesc('created_at')->slice(0,5),
            "themes_counts"=>Theme::all()->countBy('user_id')->sortDesc(),
            "user"=>Auth::user(),
            "categories"=>Category::all(),
            "categories_counts"=>Theme::all()->countBy('category_id')->sortDesc(),
            "comments"=>Comment::all(),
            "comments_counts"=>Comment::all()->countBy('theme_id')->sortDesc(),
            "guest"=>"guest"
        ]);
    }
    public function registration(){
        return view('registration');
    }
    public function auth(){
        return view('auth');
    }
    public function info(){
        return view('information', [
            "user"=>Auth::user(),
            "guest"=>"guest"
        ]);
    }
    public function themes(){
        return view('themes', [
            "user"=>Auth::user(),
            "themes"=>Theme::all()->sortByDesc('created_at'),
            "categories"=>Category::all(),
            "users"=>User::all(),
            "comments"=>Comment::all(),
            "guest"=>"guest"
        ]);
    }
    public function theme($theme_id){
        return view("theme", [
            "user"=>Auth::user(),
            "users"=>User::all(),
            "comments"=>Comment::all()->where('theme_id', $theme_id),
            "category"=>Category::all()->where('id', Theme::all()->where('id', $theme_id)->first()['category_id'])->first(),
            "theme"=>Theme::all()->where('id', $theme_id)->first(),
            "guest"=>"guest"
        ]);
    }
    public function create_theme(){
        return view("create_theme", [
            "user"=>Auth::user(),
            "categories"=>Category::all()
        ]);
    }
}
