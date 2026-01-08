<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;  
use App\Models\card;
use App\Models\custom;

class crudController extends Controller
{
    public function index(){
        return view('crud.create');
    }
    public function search(Request $request){
        if($request-> has('search')) {
            $dt_card= card::where('nama','LIKE','%'.$request->search.'%')->get();
        }
        else{
            $dt_card = card::all();
        }

        return view('Dashboard.Dashuser',['dt_card'=> $dt_card]);
    }

    public function insert(Request $request){
        //dd($request-> all());

        $validatedData = $request->validate([
            'nama' => '',
            'harga' => '',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi'=>  '',
        ]);
        if($request->file('gambar')){
            $validatedData['gambar'] = $request->file('gambar')->store('images','public');
        }
    
        card::create ($validatedData);
        return redirect()->route('admin')->with('success', 'Product created successfully!');
    }
    public function insert2(Request $request)
    {
        // Validasi data yang diterima
        $validatedData = $request->validate([
            'nama' => 'required|string',
            'diameter' => 'required|string',
            'bahan' => 'required|string',
            'warna' => 'required|string',
        ]);

        // Simpan data ke dalam tabel 'customs'
        custom::create($validatedData);
        // dd('Custom Success: ' . session('success'));

        // Redirect ke halaman lain dengan pesan sukses
        return redirect()->route('insert2')->with('success', 'Data berhasil disimpan!');
    }
    public function update($id){
        $data= card::find($id);
        return view('crud.update', compact ('data'));
    }
    public function updatedt(Request $request, $id){
        // $data= card::find($id);
        // $data->update($request->all());
        // return redirect()->route('admin')->with('Data berhasil diupdate');

        $validatedData = $request->validate([
            'nama' => '',
            'harga' => '',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi' => '',
        ]);
    
    
        $transaksi = card::findOrFail($id);

        // Update nama dan total pembayaran
        $transaksi->nama = $request->input('nama');
        $transaksi->harga = $request->input('harga');
    
        // Proses upload gambar jika ada file gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($transaksi->gambar) {
                Storage::delete('public/' . $transaksi->gambar);
            }
    
            // Simpan gambar baru
            $path = $request->file('gambar')->store('images', 'public');
            $transaksi->gambar = $path;
        }
        $transaksi->deskripsi = $request->input('deskripsi');
    
        // Simpan perubahan
        $transaksi->save();
    

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin')->with('success', 'Data berhasil diupdate.');
    }
    public function delete($id){
        $data= card::find($id);
        $data->delete();
        return redirect()->route('admin')->with('Data berhasil dihapus');
    }
}
