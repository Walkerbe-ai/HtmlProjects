<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index(){
        $subjects = Subject::all();
        $posts = Post::all();
        $comments = Comment::all();
        $user_post = User::find($posts['user_id']);

        foreach ($posts as $post) {
            $post->comment_count = Comment::all()
                ->where('post_id', $post->id)->count();
                
        }
        return view('post', ["posts" => $posts,'user_post' => $user_post]);
    }
    public function showPosts($postId)
    {
        $posts = Post::find($postId);
        $user_post = User::find($posts['user_id']);
        $comments = Comment::where('post_id', $postId)->get();
        foreach ($comments as $comment) {
            $comment->comment_user = User::find($comment['user_id']);}
    

        return view('postdesc', ['posts' => $posts, 'comments' => $comments, 'user_post' => $user_post,]);
    }
    
}
