<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CreatePostController extends Controller
{
    function create_post(){
        $posts = Post::all();
        return view('create_post', ["posts" => $posts]);
    }
    function post_valid(Request $request){
        Post::create([
            "title" => $request->all()["title"],
            "subject_id" => $request->all()["post_id"],
            "text" => $request->all()["text"],
            "user_id" => Auth::user()['id'],
        ]);
        return redirect("/subject_user");
    }
}
