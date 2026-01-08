<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\card;
use App\Models\custom;
use App\Models\transaksi;
use App\Http\Controllers\cardController;


class cardController extends Controller
{
    public function index()
    {
        //return view('Dashboard.DashAdmin',['dt'=>card::all()]);
        $dt_card = card::all(); // Pastikan Anda mengambil data dari database atau sumber lainnya
        //return $dt_card;
        return view('Dashboard.Dashuser', compact('dt_card'));
        
    }
    public function index2($id)
    {
        //return view('Dashboard.DashAdmin',['dt'=>card::all()]);
        $dt_card = card::findOrFail($id); // Pastikan Anda mengambil data dari database atau sumber lainnya
        //return $dt_card;
        return view('Dashboard.Deskripsi', compact('dt_card'));
        
    }
    public function indexi(){
        $dt_card = card::all();
        return view('Dashboard.DashAdmin', compact('dt_card'));
    }
    public function indexx(){
        $dt_tr = transaksi::all();
        return view('crud.strukp', compact('dt_tr'));
    }
    public function riwayat($id){
        $dt_r=transaksi::findOrFail($id);
        return view('crud.riwayat',compact('dt_r'));
    }
    public function indexxx(){
        $dt_cust = custom::all();
        return view('crud.custome', compact('dt_cust'));
    }
    public function trsk($id)
    {
        // Ambil data post berdasarkan ID
        $isidata = card::findOrFail($id);

        // Tampilkan halaman form edit dengan data post
        return view('crud.ctransaksi', compact('isidata'));
    }
    


    
}
