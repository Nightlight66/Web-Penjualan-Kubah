<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <h1 class="text-center mb-5 mt-4">CUSTOM KUBAH</h1>
<table class="table">
  <thead>
    <tr>
    <th scope="col">Customer</th>
      <th scope="col">Diameter</th>
      <th scope="col">Bahan</th>
      <th scope="col">Warna</th>
      
    </tr>
  </thead>
  <tbody>
      @foreach($dt_cust as $t)
      <tr>
        <td>{{$t->nama}}</td>
        <td>{{$t-> diameter}}</td>
        <td>{{$t-> bahan}}</td>
        <td>{{$t-> warna}}</td>
        </td>
    </tr>
    @endforeach
  </tbody>
</table>

</body>
</html>