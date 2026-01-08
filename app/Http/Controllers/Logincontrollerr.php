<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Logincontrollerr;
use Illuminate\Support\Facades\Auth;

class Logincontrollerr extends Controller
{
    public function index(){
        
        return view('LoginReg.login',[
            'title'=>'login'
        ]);
    }

    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('Dashboard.DashAdmin');
        } else {
            return redirect()->route('Dashboard.Dashuser');
        }
    }

    public function authenticate(Request $request){

        $credentials=$request->validate([
            'username'=>'',
            'password'=>'required|min:6'
        ]);
        // dd('berhasillogin');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
        
            // Cek apakah username dan role cocok untuk admin
            if ( Auth::user()->username === 'admin') {
                // Jika pengguna adalah admin dengan username "admin", arahkan ke halaman admin
                return redirect()->intended('/admin');
            } else {
                // Jika bukan admin atau bukan username "admin", arahkan ke halaman card
                return redirect()->intended('/card');
            }
        }
        

        return back()->with('loginError','Fail!!!');
    }

    public function logout(Request $request){
        
        Auth::logout();
 
        $request->session()->invalidate();
 
        $request->session()->regenerateToken();
 
        return redirect('/login');
    }

    public function dashboard()
    {
        // Ambil data username pengguna yang login
        $username = Auth::user()->username;
        return view('dashboard', compact('username'));
    }
}
