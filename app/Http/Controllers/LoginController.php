<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect('home');
        }else{
            return view('login');
        }
    }

    public function actionlogin(Request $request)
    {
        $data = [
            'username' => $request->input('username'),
            'password' => $request->input('password'),
        ];

        if (Auth::Attempt($data)) {
            sweetalert()->addSuccess('Aku Kembali 🏃‍♂️');
            if (Auth::user()->levelUser == 'admin') {
                return redirect('admin');
            } else {
                return redirect('home');
            }
        }else{
            sweetalert()->addError('Email atau Password Salah');
            return redirect('/');
        }
    }
    
    public function actionlogout()
    {
        Auth::logout();
        sweetalert()->addInfo('Aku Pergi 🏃‍♂️‍➡️');
        return redirect('/');
    }
}
