<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function signout(){
        Session::flush();
        Auth::logout();
        return redirect("/");
    }
    public function signup_valid(Request $request){

        User::create([
            "email"=>$request->all()['email'],
            "nickname"=>$request->all()['nickname'],
            "password"=>$request->all()['password'],
        ]);
        
        if(Auth::attempt($request->only('email', 'password'))){
            return redirect('/');
        }
        else{
            return redirect()->back();
        }
    }
    public function signin_valid(Request $request){
        if(Auth::attempt($request->only('email', 'password'))){
            return redirect('/');
        }
        else{
            return redirect()->back();
        }
    }
}
