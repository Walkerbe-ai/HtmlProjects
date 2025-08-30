<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    function signin(){
        return view('signin');
    }
    function signup(){
        return view('signup');
    }
    function editprofile(){
        return view('editprofile');
    }
    function signout(){
        Session::flush('');
        Auth::logout();
        return redirect("/");
    }
    function signup_valid(Request $request){
        User::create([
            "email" => $request->all()["email"],
            "name" => $request->all()["name"],
            "password" =>$request->all()["password"],
        ]);
        return redirect("/signin");
    }
    function signin_valid(Request $request){
        $credentials = $request->validate([
            'email' =>['required', 'email'], 
            'password' =>['required'],
        ]);
        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect("/");
        }
        return redirect()->back();
        
    }
    function editprofile_valid(Request $request){
        $users = User::find(Auth::user()['id']);
        $users->email = $request->all()["email"];
        $users->name = $request->all()["name"];
        $users->password = $request->all()["password"];
        if($request->all()["password"] == $request->all()["re_password"]){
            $users->save();
            return redirect("/");}
        else{return redirect()->back();}
    }
    
    
}
