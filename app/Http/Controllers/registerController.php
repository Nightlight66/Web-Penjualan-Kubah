<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class registerController extends Controller
{
    public function create(){
        
        return view('LoginReg.register',[
            'title'=>'register'
        ]);
}
    public function store(Request $request){
        
        //return $request->all();
        $validatedData = $request->validate([ //validate data
            'username'=>'required|min:3',
            'email'=>'required|email',
            'password'=>'required|min:4'
        ]);
        
        $validatedData['password']= Hash::make($validatedData['password']); //hashing data
        User::create($validatedData); //mengirimkan ke database
        // $request->session()->flash('success','berhasil membuat akun, silahkan login'); //flash message
        return redirect('/login')->with('success','berhasil membuat akun, silahkan login');
        //dd('berhasil');


}
}
