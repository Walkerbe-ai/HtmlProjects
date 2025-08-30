<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CreateSubjectController extends Controller
{
    function create_subject(){
        return view('create_subject');
    }
    function subject_valid(Request $request){
        Subject::create([
            "title" => $request->all()["title"],
            "user_id" => Auth::user()['id'],
        ]);
        return redirect("/subject_user");
    }
}
