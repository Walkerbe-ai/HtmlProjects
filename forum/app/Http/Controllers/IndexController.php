<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class IndexController extends Controller
{
    public function index(){
        $subjects = Subject::all();
        $posts = Post::all();
        foreach ($subjects as $subject) {
            $subject->post_count = Post::all()
                ->where('subject_id', $subject->id)
                ->count();
            $subject->post_user = User::find($subject['user_id']);
        }
        return view('index', ["subjects" => $subjects]);
    }
    public function showPosts($subjectId)
    {
        $subject = Subject::find($subjectId);

        $posts = Post::where('subject_id', $subjectId)->get();
        
        foreach ($posts as $post) {
            $post->comment_count = Comment::all()
                ->where('post_id', $post->id)->count();
                $post->post_user = User::find($post['user_id']);
        }
        return view('post', ['posts' => $posts]);
    }
    
}
