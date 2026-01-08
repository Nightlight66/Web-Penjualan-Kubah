<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head><script src="../assets/js/color-modes.js"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.122.0">
    <title>Headers · Bootstrap v5.3</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/headers/">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jacques+Francois&display=swap" rel="stylesheet">

    <link href="bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

    .bg2{
        background-color: white;
        margin-top: 40px;    
    }
    .row {
        display: flex;
        flex-wrap: wrap; /* Membuat card membungkus ke baris baru jika tidak cukup ruang */
        justify-content: space-between; /* Mengatur jarak antar card */
        }
    .container {
        max-width: 1200px;
        margin: auto;
        padding: 20px;
    }
    
    h1 {
        font-family: "Jacques Francois", serif;
        font-weight: 400;
        font-style: normal;
        color: white;
        margin-left: 400px;
        margin-bottom: 230px;
        margin-top: 50px;
        font-size: 50px;
    }   
    .b-example-divider{
        background-color: #3AB7B7;
    }
    .atas{
        background-color:#3AB7B7;
    }
    .bawah{
        background-color:#68D6DD;
    }
    .btn {
        width: 180px;
        margin-left: -10px;
        margin-bottom: 10px;
    }
    .card{
        margin: 0 30px;
        width: 220px; /* Biarkan card menyesuaikan ukuran kolomnya */
        height: 330px;   
        padding: 16px;
        margin-bottom: 30px;
    }
    .custom-header {
        height: 65px;
        max-width: 1200px; /* Atur lebar maksimum */
        margin: 0 auto; /* Pusatkan header */
        padding: 10px; /* Atur padding sesuai keinginan */
        background-color: white; /* Warna latar belakang putih */
    }
    
</style>

<body style="background-color:#3AB7B7;">
<div class="atas">
    <div class="b-example-divider">
        <div class="bg2">
            <header class="custom-header p-3 text-bg-White">
                <div class="container2">
                    <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                    <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none">
                        <svg class="bi me-2" width="40" height="32" role="img" aria-label="Bootstrap"><use xlink:href="#bootstrap"/></svg>
                    </a>

                    <ul class="nav col-12 col-lg-auto me-auto mb-2 justify-content-center mb-md-0">
                        <li><a href="#" class="nav-link px-2 text-black me-auto">Kelompok 2</a></li>
                        <li><a href="#" class="nav-link px-2 text-black">Home</a></li>
                    </ul>

                    <form class="col-12 col-lg-auto mb-3 mb-lg-0 me-lg-3" action="/search" method="get">
                        <input type="search" name="search" class="form-control form-control-dark text-bg-White" placeholder="Search..." aria-label="Search">
                    </form>

                    <div class="text-end">
                        <button type="button" class="btn btn-warning text-black" onclick="window.location.href='/logout'">Logout</button>
                    </div>
                </div>
            </header>
        </div>
    </div>
</div>
        
<img class="float-end " style="margin-top:30dp;" src="image8.png" alt="">
    <script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

<h1>KUBAH MASJID</h1>

<div class="bawah">
    <div class="container mt-3" style="background-color: #68D6DD;">
        <div class="row">
            @foreach($dt_card as $i)
                <div class="col-md-3  mt-2"> <!-- Menggunakan col-md-3 untuk memastikan 4 card dalam satu baris -->
                    <div class="card custom-card">
                        <div class="card-body">
                            <img src="{{ asset('storage/'.$i->gambar) }}" alt="png" style="width: 180px; height:170px; margin-left:-10px;">
                            <h5 class="card-title">{{$i->nama}}</h5> 
                            <h6 class="card-title">{{ number_format($i->harga, 0, ',', '.') }}</h6>
                            <a href="/deskripsi/{{$i->id}}" class="btn btn-primary">Lihat Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

</body>
</html>
