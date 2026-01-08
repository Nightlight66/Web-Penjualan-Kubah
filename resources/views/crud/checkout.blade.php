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

    .back {
        position: absolute;
        top: 20px;
        right: 20px;
        background-color: #4CAF50; /* Warna hijau */
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        text-decoration: none;
    }

    .back:hover {
        background-color: #45a049; /* Warna hijau lebih gelap saat hover */
    }
    
    </style>
<body>
    <div class="card" style="width: 18rem;">
    <img src="pay.png" class="card-img-top" alt="..." style="width: 60px;">
        <div class="card-body">
          <h5 class="card-title">Silakan Bayar</h5>
          <table>
            <tr>
                <td>Nama</td>
                <td>: {{$order->nama}}</td>
            </tr>
            <tr>
                <td>Harga</td>
                <td>: {{$order->total_pm}}</td>
            </tr>
          </table>
          <button class="btn btn-primary" id="pay-button">Bayar</button>
        </div>
      </div>
      <button class="back" onclick="window.location.href='{{ url('/card') }}'">Kembali ke Beranda</button>


      <script type="text/javascript">
        // For example trigger on button clicked, or any time you need
        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function () {
          // Trigger snap popup. @TODO: Replace TRANSACTION_TOKEN_HERE with your transaction token.
          // Also, use the embedId that you defined in the div above, here.
          window.snap.pay('{{$snapToken}}', {
            onSuccess: function (result) {
              /* You may add your own implementation here */
              alert("Pembayaran Berhasil"); 
              // window.location.href='/riwayat/{{$order->id}}'
              console.log(result);
            },
            onPending: function (result) {
              /* You may add your own implementation here */
              alert("Tunggu Pembayaranmu"); console.log(result);
            },
            onError: function (result) {
              /* You may add your own implementation here */
              alert("Pembayaran Gagal!"); console.log(result);
            },
            onClose: function () {
              /* You may add your own implementation here */
              alert('Tutup Popup Tanpa Menyelesaikan pembayaran');
            }
          });
        });
      </script>

</body>
</html>
