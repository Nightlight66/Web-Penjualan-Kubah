<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <h1 class="text-center mb-5 mt-4">BUKTI PEMBAYARAN</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col">Nama</th>
      <th scope="col">Alamat</th>
      <th scope="col">Jumlah Pesanan</th>
      <th scope="col">Total Pembayaran</th>
      <th scope="col">Pembayaran</th>
    </tr>
  </thead>
  <tbody>
      @foreach($dt_tr as $t)
      <tr>
        <td>{{$t-> nama}}</td>
        <td>{{$t-> alamat}}</td>
        <td>{{$t-> jmlh_ps}}</td>
        <td>{{$t-> total_pm}}</td>
        <td>
        <img class="" style="width: 100px; height: 50px;" src="brhsl.jpg" alt="">
        </td>
    </tr>
    @endforeach
  </tbody>
</table>

</body>
</html>