<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThemeController extends Controller
{
    public function create(Request $request){
        Theme::create([
            'title'=> $request->all()['title'],
            'category_id'=> $request->all()['category'],
            'user_id'=>Auth::user()->id,
            'details'=> $request->all()['details'],
        ]);
        return redirect('/themes');
    }

    public function sort_filter(Request $request){
        $sort_element = $request->all()['sort_element'];
        $sort_order = $request->all()['sort_method'];
        $filter = $request->all()['category'];
        if($filter == 0){
            if($sort_order == 'asc'){
            return view('themes', [
                "user"=>Auth::user(),
                "themes"=>Theme::all()->sortBy($sort_element),
                "categories"=>Category::all(),
                "users"=>User::all(),
                "comments"=>Comment::all(),
                "guest"=>"guest"
            ]);
        }
            else{
                return view('themes', [
                    "user"=>Auth::user(),
                    "themes"=>Theme::all()->sortByDesc($sort_element),
                    "categories"=>Category::all(),
                    "users"=>User::all(),
                    "comments"=>Comment::all(),
                    "guest"=>"guest"
                ]);
            }
        }
        else{
            if($sort_order == "asc"){
            return view('themes', [
                "user"=>Auth::user(),
                "themes"=>Theme::all()->where('category_id', $filter)->sortBy($sort_element),
                "categories"=>Category::all(),
                "users"=>User::all(),
                "comments"=>Comment::all(),
                "guest"=>"guest"
            ]);
        }
            else{
                return view('themes', [
                    "user"=>Auth::user(),
                    "themes"=>Theme::all()->where('category_id', $filter)->sortByDesc($sort_element),
                    "categories"=>Category::all(),
                    "users"=>User::all(),
                    "comments"=>Comment::all(),
                    "guest"=>"guest"
                ]);
            }
        }
    }        
}
