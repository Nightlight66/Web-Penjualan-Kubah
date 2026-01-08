<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
            body {
            background-color: #e9ecef; /* Latar belakang abu-abu terang */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Font modern */
            color: #495057; /* Warna teks umum */
            display: flex; /* Menggunakan Flexbox */
            justify-content: center; /* Memusatkan secara horizontal */
            align-items: center; /* Memusatkan secara vertikal */
            height: 100vh; /* Mengatur tinggi body 100% dari viewport */
            margin: 0; /* Menghilangkan margin default */
        }

        h1 {
            margin-bottom: 20px; /* Jarak di bawah judul */
            font-size: 2.5rem; /* Ukuran font yang lebih besar */
            font-weight: 600; /* Berat font yang lebih tebal */
            color: #343a40; /* Warna gelap untuk judul */
            text-align: center; /* Rata tengah teks */
        }

        .card {
            border: none; /* Menghilangkan border default */
            border-radius: 15px; /* Sudut yang lebih lembut */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); /* Bayangan yang lebih dalam */
            overflow: hidden; /* Menghindari elemen yang keluar dari card */
            width: 100%; /* Lebar card 100% dari kontainer */
            max-width: 30rem; /* Lebar maksimal card */
        }

        .form-group label {
            font-weight: 500; /* Berat font label */
            margin-bottom: 5px; /* Jarak bawah label */
        }

        .form-control {
            border-radius: 5px; /* Sudut input yang lebih lembut */
            border: 1px solid #ced4da; /* Border warna netral */
            transition: border-color 0.3s; /* Transisi saat fokus */
        }

        .form-control:focus {
            border-color: #80bdff; /* Warna border saat fokus */
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.25); /* Bayangan saat fokus */
        }

        .form-control-file {
            border-radius: 5px; /* Sudut input file yang lebih lembut */
            padding: 10px; /* Padding untuk input file */
        }

        .btn-primary {
            background-color: #007bff; /* Warna latar belakang tombol */
            border: none; /* Menghilangkan border */
            border-radius: 5px; /* Sudut tombol yang lebih lembut */
            padding: 10px 20px; /* Padding tombol */
            font-size: 1rem; /* Ukuran font tombol */
            transition: background-color 0.3s, transform 0.2s; /* Transisi saat hover */
        }

        .btn-primary:hover {
            background-color: #0056b3; /* Warna saat hover */
            transform: scale(1.05); /* Efek zoom saat hover */
        }

        @media (max-width: 576px) {
            .card {
                width: 90%; /* Lebar card responsif */
            }
        }
</style>

<body>
    <div class="row justify-content-center">
        <h1 class="text-center mt-3">UPDATE DATA</h1>
        <div class="card m-3" style="width: 30rem;">
            <form action="{{ route('crud.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{$data->nama}}" required>
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" class="form-control" id="harga" name="harga" value="{{$data->harga}}" required>
                    </div>
                    <div class="form-group">
                        <label for="gambar">Gambar</label>
                        <input type="file" class="form-control-file" id="gambar" name="gambar" accept="image/*" value="{{$data->gambar}}" required>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <input type="text" class="form-control" id="deskripsi" name="deskripsi" value="{{$data->deskripsi}}" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary ">Kirim</button>
                
            </form>
        </div>
    </div>


    


    
</body>
</html>