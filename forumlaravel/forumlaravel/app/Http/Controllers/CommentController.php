<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function create(Request $request, $theme_id){
        Comment::create([
            "text"=>$request->all()["text"],
            "user_id"=>Auth::user()->id,
            "theme_id"=>$theme_id
        ]);
        return redirect()->back();
    }
}
