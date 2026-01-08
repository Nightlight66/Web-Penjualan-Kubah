<?php

namespace Database\Seeders;
use App\Models\user;
use App\Models\card;
use App\Models\transaksi;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        user::create(['username'=>'admin','email'=>'admin@gmail.com','password'=>'adminkubah']);
        user::create(['username'=>'user','email'=>'user@gmail.com','password'=>'userabc']);

        card::create(['nama'=>'TYPE A','harga'=>'400000','deskripsi'=>'ini adalah type A','gambar'=>'type A.png']);
        card::create(['nama'=>'TYPE B','harga'=>'70000','deskripsi'=>'ini adalah type B','gambar'=>'type B.png']);

        transaksi::create(['nama'=>'bi','alamat'=>'ni','jmlh_ps'=>'1','total_pm'=>'200']);
        transaksi::create(['nama'=>'coba','alamat'=>'knk','jmlh_ps'=>'2','total_pm'=>'30']);
    }
}
