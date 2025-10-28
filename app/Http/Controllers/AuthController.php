<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index() {
        return view ('auth.login');
    }

    public function login(Request $request) {
        
        $user = User::where('username', $request->username)->first();
        if(!$user || !Hash::check($request->password, $user->password)){
            return back()->withInput()->with('error', 'Incorrect username or password');
        }
        Auth::login($user);
        $request->session()->regenerate();
        $request>session('role', $user->role);
        // History::create([
        //     'user_id' => $user->id,
        //     'action' => 'login',
        //     'table_name' => 'users',
        //     'record_id' => $user->id,
        //     'description' => 'User '.$user->username.' logged in',
        // ]);
        return redirect()->route('index')->with('success', 'Login Berhasil');

    }

      public function logout(Request $request){
        History::create([
            'user_id' => Auth::user()->id,
            'action' => 'logout',
            'table_name' => 'users',
            'record_id' => Auth::user()->id,
            'description' => 'User '.Auth::user()->username.' logged out',
         ]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Auth::logout();
        return redirect()->route('login');
    }
}
