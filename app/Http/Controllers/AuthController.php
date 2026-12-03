<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth; // gave ons premisions om gebruiken Auth::attempt,user,logout
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //login

    public function login(Request $request){
        $email = $request->input('email');
        $password = $request->input('password');

        if (Auth::attempt([
            'email' => $email,
            'password' => $password
        ])) {
            $request->session()->regenerate(); // besherming van session fixation. Als imand veet session id. Session wordt elk keer recreate

            return redirect('/');
        }

        return back();
    }

    //logout

    public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
}
}
