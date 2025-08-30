<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PostUserController extends Controller
{
    public function userPosts()
    {
        $subjects = Subject::all();
        
        // $posts = Post::where('subject_id', $subjectId)->get();
        
        foreach ($subjects as $subject) {
            $subject->post_count = Post::all()
                ->where('subject_id', $subject->id)->count();
                $subject->post_user = User::find($subject['user_id']);
        }
        return view('subject_user', ['subjects' => $subjects]);
    }
}
