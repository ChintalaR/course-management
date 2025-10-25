<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function registration(Request $request){
        // dd($request->all());
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:8',
            'confirm_password'=>'required|confirmed:password'
        ]);
        // dd($request->all());
        $data=$request->all();
        $data['password']=bcrypt($data['password']);
        unset($data['confirm_password']);
        User::create($data);
        return redirect()->route('login');
    }
    
    public function authenticate(Request $request){
        $request->validate([
            'email'=>'required|email|exists:users',
            'password'=>'required',
        ]);
        $credentials=$request->all();
        unset($credentials['_token']);
        if(Auth::attempt($credentials,true)){
            return redirect()->route('course.index');
        }
        return redirect()->back()->with('password','Invalid Credentials');
    }

    public function logout(){
        if(Auth::check()){
            Auth::logout();
        }
        return redirect()->route('login');
    }
}
