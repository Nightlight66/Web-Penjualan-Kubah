<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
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

<script>
    // Misalkan harga tetap per pesanan
    const hargaPerPesanan = {{$isidata->harga}}; 

    function calculateTotal() {
            const jumlahPesanan = parseInt(document.getElementById('jmlh_ps').value) || 0;
            const totalPembayaran = hargaPerPesanan * jumlahPesanan;
            document.getElementById('total_pm').value = totalPembayaran.toFixed(2); // Format dua desimal
        }
</script>
<body>

    
    <div class="row justify-content-center">
        <div class="card m-3" style="width: 30rem;">
            <form action="/checkout" method="post">
                <h2 class="text-center mt-3">TRANSAKSI</h2>
                @csrf
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ Auth::user()->username }}" readonly required>
                    </div>
                    <div class="form-group">
                        <label for="harga">Alamat</label>
                        <input type="text" class="form-control" id="alamat" name="alamat" required>
                    </div>
                    <div class="form-group">
                        <label for="jmlh_ps">Jumlah Pesanan</label>
                        <input type="number" class="form-control" id="jmlh_ps" name="jmlh_ps" required oninput="calculateTotal()">
                    </div>
                    <div class="form-group">
                        <label for="total_pm">Total Pembayaran</label>
                        <input type="number" class="form-control" id="total_pm" name="total_pm" value="0" readonly>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3 d-flex">Bayar</button>
                
            </form>
        </div>
    </div>


</body>
</html>