<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

      public function loginPage()
    {
        if (Auth::id()) {
           return redirect()->route('dashboard');
        }
            return view('login');
    
    }
    // // Register new user
    // public function register(Request $request)
    // {
    //     $data = $request->validate([
    //         'name'                  => 'required',
    //         'email'                 => 'required|email',
    //         'password'              => 'required|confirmed',
    //     ]);

    //       $data['password'] = Hash::make($data['password']);

    //     $user=User::create($data);

    //     if ($user) {
    //         return redirect()->route('login');
    //     }

    //     // return back()->with('error', 'Something went wrong.');
    // }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            // $request->session()->regenerate();
            return redirect()->back();
        }
    }

     public function logout()
    {
        Auth::logout();

        return redirect()->route('home');
    }

    // Dashboard
    public function dashboardPage()
    {
        if (Gate::allows('isAdmin'))
        {
            return "Hello u are admin";
        }
        else{
            return "Access denied";
        }

            // return view('dashboard');
    }

     public function ViewProfile()
    {

            return view('profile');
    }

     public function ViewPost()
    {

            return view('posts');
    }



}
