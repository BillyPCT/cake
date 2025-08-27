<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Session;
class authentikasicontroller extends Controller
{
    public function register(){
return view('auth.register');

    }
    // public function portal(){
    //     return view('portal');
        
    //         }
    public function registerproses(Request $request)
{
    $request->validate([
        'username' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        // 'role' => 'required|in:admin,customer',
        'password' => 'required|confirmed|min:6',
        'alamat'=>'required',
    ]);

    $user = User::create([
        'username' => $request->username,
        'email' => $request->email,
        'role'     => 'customer', // 👈 otomatis set role customer

        // 'role' => $request->role,
        'alamat' => $request->alamat,

        'password' => Hash::make($request->password),
    ]);

    Auth::login($user); 

    // 🔁 Redirect sesuai role
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard'); // 🔁 ke dashboard admin
    } else {
        return redirect()->route('dashboard'); // 🔁 ke dashboard customer
    }
}


    public function login()
    {
        if (Auth::check()) {
            return redirect('home');
        }else{
            return view('auth.login');
        }
    }

    public function loginproses(Request $request)
{
    $data = [
        'email' => $request->input('email'),
        'password' => $request->input('password'),
    ];

    if (Auth::attempt($data)) {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('dashboard');
        }
    } else {
        Session::flash('error', 'email atau Password Salah');
        return redirect('/login');
    }
}


    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
    public function home()
    {
        return view('dashboard.dashboard_home');

    }



public function daftaradmin(){
return view('auth.daftaradmin');

    }
    // public function portal(){
    //     return view('portal');
        
    //         }
    public function daftaradminproses(Request $request)
{
    $request->validate([
        'username' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        // 'role' => 'required|in:admin,customer',
        'password' => 'required|confirmed|min:6',
        'alamat'=>'required',
    ]);

    $user = User::create([
        'username' => $request->username,
        'email' => $request->email,
        'role'     => 'admin', // 👈 otomatis set role customer

        // 'role' => $request->role,
        'alamat' => $request->alamat,

        'password' => Hash::make($request->password),
    ]);

    

    // 🔁 Redirect sesuai role
    if ($user->role === 'admin') {
        return redirect()->route('auth.daftaradmin'); // 🔁 ke dashboard admin
    } else {
        return redirect()->route('auth.daftaradmin'); // 🔁 ke dashboard customer
    }
}



}