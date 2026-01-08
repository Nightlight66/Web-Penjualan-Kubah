<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\cardController;
use App\Http\Controllers\Logincontrollerr;
use App\Http\Controllers\registerController;
use App\Http\Controllers\crudController;
use App\Http\Controllers\transaksiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::POST('/fetch-data', function () {
    $response = Http::withoutVerifying()->get('https://example.com');

    if ($response->successful()) {
        return response()->json(['data' => $response->body()]);
    } else {
        return response()->json(['error' => 'Error: ' . $response->status()], $response->status());
    }
});

Route::get('/show-item', [cardController::class, 'showItem'])->name('show-item');

Route::get('/', function () {
    return view('LoginReg.login');
})->middleware('guest');

Route::get('/card', function () {
    return view('Dashboard.Dashuser');
})->middleware('guest');
Route::get('/deskripsi', function () {
    return view('Dashboard.Deskripsi');
})->middleware('guest');

Route::get('/card', [cardController::class,'index'])->name('card');

// Route::get('/insert/{id}', [cardController::class, 'trsk']);
Route::post('/insert/{id}', [cardController::class, 'trsk']);

Route::get('/deskripsi/{id}', [cardController::class,'index2'])->name('item.show');
Route::post('/insert/{id}', [cardController::class, 'trsk'])->name('crud.ctransaksi');
Route::get('/admin', [cardController::class,'indexi'])->name('admin');
Route::get('/struk', [cardController::class,'indexx'])->name('struk');
Route::get('/custom', [cardController::class,'indexxx'])->name('custom');
Route::get('/insert', [transaksiController::class,'index']);
Route::post('/checkout', [transaksiController::class,'checkout']);
// Route::post('/checkout', [transaksiController::class,'checkout']);

Route::get('/riwayat/{id}',[cardController::class,'riwayat']);

Route::get('/login', [Logincontrollerr::class,'index']);
Route::post('/login', [Logincontrollerr::class,'authenticate']);
Route::get('/logout', [Logincontrollerr::class,'logout']);

Route::get('/register', [registerController::class,'create']);
Route::post('/register', [registerController::class,'store']); 

Route::get('/create', [crudController::class,'index'])->name('create');
Route::post('/insert', [crudController::class,'insert']);
Route::get('/custome', [cardController::class,'indexxx'])->name('custom');
Route::get('/custom', [crudController::class,'insert2'])->name('insert2');

Route::get('/update/{id}', [crudController::class,'update'])->name('update');
// Route::POST('/updatedt/{id}', [crudController::class,'updatedt'])->name('updatedt');
Route::put('/updatedt/{id}', [crudController::class,'updatedt'])->name('crud.update');

Route::get('/delete/{id}', [crudController::class,'delete'])->name('delete');

Route::get('/search', [crudController::class,'search']);


// Route::get('/createtr', [transaksiController::class,'index'])->name('create');
// Route::post('/insertt', [transaksiController::class,'insertt'])->name('insertt');


