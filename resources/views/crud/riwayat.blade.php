<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- @TODO: replace SET_YOUR_CLIENT_KEY_HERE with your client key -->
        <script type="text/javascript"
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{config('midtrans.client_key')}}"></script>
<!-- Note: replace with src="https://app.midtrans.com/snap/snap.js" for Production environment -->
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

    <style>
        /* Reset dasar */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }
    
    body {
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: Arial, sans-serif;
        background-color: #f4f4f9;
        min-height: 100vh;
    }
    
    /* Kontainer Utama */
    .container {
        width: 100%;
        max-width: 500px;
        padding: 20px;
        text-align: center;
    }
    
    
    /* Judul */
    .title {
        font-size: 24px;
        color: #333;
        margin-top: 20px;
    }
    
    /* Card */
    .card {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    /* Grup Form */
    .form-group {
        margin-bottom: 15px;
        text-align: left;
    }
    
    .form-group label {
        font-weight: bold;
        color: #555;
        display: block;
        margin-bottom: 5px;
    }
    
    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
    }
    h2 {
        text-align: center; /* Meratakan teks ke tengah */
        margin-top: 20px;  /* Menambahkan margin atas jika diperlukan */
    }
    
    /* Tombol */
    .btn-submit {
        width: 100%;
        padding: 15px;
        background-color: #007bff;
        border: none;
        border-radius: 5px;
        color: #fff;
        font-size: 20px;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-top: 10px;
    }
    
    .btn-submit:hover {
        background-color: #0056b3;
    }
    
    /* Animasi Fokus */
    .form-group input:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
    }
    
    </style>
<body>
<div class="card" style="width: 18rem;">
    
        <div class="card-body">
          <h5 class="card-title">Riwayat Pembayaran</h5>
          <table>
            @foreach($dt_r as $o)
            <tr>
                <td>Nama</td>
                <td>: {{$o-> nama}}</td>
            </tr>
           <tr>
            <td>Alamat</td>
            <td>: {{$o-> alamat}}</td>
           </tr>
           <tr>
                <td>Jumlah Pesanan</td>
                <td>: {{$o-> jmlh_ps}}</td>
           </tr>
            <tr>
                <td>Harga</td>
                <td>: {{$o->total_pm}}</td>
            </tr>
            @endforeach
          </table>
          <button class="btn btn-primary" id="pay-button">detail</button>
        </div>
      </div>
</body>
</html>