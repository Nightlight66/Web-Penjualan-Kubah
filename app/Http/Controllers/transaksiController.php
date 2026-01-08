<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\transaksi;
use Midtrans\Config;
use Midtrans\Snap;

class transaksiController extends Controller
{
    public function index(){
        return view('crud.ctransaksi');
    }
    // public function insertt(Request $request){
    //     dd($request-> all());
    //     transaksi::create($request->all());
    //     // // return redirect()->route('transaksi')->with('success', 'Product created successfully!');
    //     // try { 
    //     //     transaksi::create($request->all());
    //     //     return redirect()->route('transaksi')->with('success', 'Data inserted successfully!');
    //     // } catch (\Exception $e) {
    //     //     return redirect()->route('transaksi')->with('error', 'Failed to insert data: ' . $e->getMessage());
    //     // }
    // }
    // public function insertt(Request $request){
    //     //dd($request-> all());
    //     $validatedData = $request->validate([
    //         'nama' => '',
    //         'alamat' => '',
    //         'jmlh_ps' => '',
    //         'total_pm' => '',
    //         'metode_pm' => '',
    //     ]);
    //     transaksi::create ($validatedData);
    //     return redirect()->route('card')->with('success', 'Product created successfully!');
    // }

    public function checkout(Request $request){
        $order = transaksi::create($request->all());

        // Set your Merchant Server Key
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = false;
        // Set sanitization on (default)
        \Midtrans\Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        \Midtrans\Config::$is3ds = true;

    // Membuat order_id unik dengan ID order, timestamp, dan tambahan angka acak
    $order_id = 'ORDER-' . $order->id . '-' . time() . '-' . rand(1, 100); // Memastikan order_id unik

    $params = array(
        'transaction_details' => array(
            'order_id' => $order_id,  // Menggunakan order_id yang baru dibuat
            'gross_amount' => $order->total_pm,
        ),
        'customer_details' => array(
            'name' => $request->nama,
            'alamat' => $request->alamat,
        ),
    );

        $snapToken = \Midtrans\Snap::getSnapToken($params);
        return view('crud.checkout', compact('snapToken', 'order'));
    }
    public function fetchData()
    {
        $response = Http::withoutVerifying()->get('https://example.com');

        if ($response->successful()) {
            // Menangani respons jika berhasil
            $data = $response->body(); // Mengambil body dari respons
            return response()->json(['data' => $data]); // Kembalikan data sebagai JSON
        } else {
            // Menangani kesalahan jika tidak berhasil
            return response()->json(['error' => 'Error: ' . $response->status()], $response->status());
        }
    }
    public function invoice($id){
        $order=transaksi::find($id);
        return view('crud.riwayat',compact('order'));
    }
}
