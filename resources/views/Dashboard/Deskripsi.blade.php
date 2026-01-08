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
        img{
            margin-top: 30px;
            border-radius: 10px;
        }
        .container{
            position: relative; /* Wadah harus memiliki posisi relatif */
        }
        .desk{
            background: white;
            width: 550px;
            height: 330px;
            margin-top: 50px;
            border-radius: 10px;
        }
        .desk p{
            margin-left: 10px;
            margin-right: 10px;
        }
        .custom{
            background: white;
            width: 600px;
            height: 400px;
            float: right;
            position: absolute;
            top: 0;
            margin-top: 30px;
            right: 0;
            align-content: center;
            justify-content: center;
            border-radius: 10px;
            margin-left: 20px;
        }
        .custom label {
            display: block;
            margin-bottom: 5px;
            margin-left: 30px;
        }
        .custom h2{
            margin-left: 30px;
        }
        

        .custom input[type="text"] {
            width: 530px;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            margin-left: 30px;
        }
        .custom select{
            width: 530px;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            margin-left: 30px;
        }
        .btn{
            float: right;
            width: 100px;
            height: 50px;
            font-family: 'Arial', sans-serif;
            font-size: 23px;
            text-align: center;        /* Posisikan teks di tengah secara horizontal */
            padding: 0;                /* Hilangkan padding default */
            line-height: 50px;
            color: black;
            font-weight: bold;
        }
        .h1{
            text-align: center;
            justify-content: center;
        }
    </style>
    
<body style="background: #3AB7B7">

    <div class="container">  

        @if($dt_card)
        <img src="{{ asset('storage/' . $dt_card->gambar) }}" alt="" style="width: 350px; height: 350px">
            <div class="desk">
                <h1 >{{ $dt_card->nama }}</h1>
                <h3>{{ $dt_card->deskripsi }}</h3>
            </div>
        @else
            <p>No data found.</p> <!-- Pesan jika tidak ada data -->
        @endif

        <form action="{{ route('insert2') }}" method="get">
            @csrf
            <div class="custom">
                <h2>CUSTOM</h2>
                <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ Auth::user()->username }}" readonly required>
                <label for="diameter">Diameter:</label>
                <select id="diameter" name="diameter">
                    <option value="3-8 m">3–8 m</option>
                    <option value="10-15 m">10–15 m</option>
                    <option value="20-30 m">20–30 m</option>
                    <option value="> 30 m">> 30 m</option>
                </select>
                <label for="bahan">Bahan:</label>
                <select name="bahan" id="bahan">
                    <option value="Galvalum">Galvalum</option>
                    <option value="Aluminium">Aluminium</option>
                    <option value="Fiber">Fiber</option>
                    <option value="Beton">Beton</option>
                    <option value="Stainless Steel">Stainless Steel</option>
                </select>
                <label for="warna">Warna:</label>
                <input type="text" class="warna" id="warna" name="warna" required>

                    <button type="submit" style="color: black;">Custom</button>
                </form>
                

            </div>

        
    </div>
            <form action="{{ route('crud.ctransaksi', $dt_card->id) }}" method="POST">
                @csrf
            <button type="submit" class="btn btn-success">Bayar</button>
        </form>
        
    </div>  
</body>
</html>