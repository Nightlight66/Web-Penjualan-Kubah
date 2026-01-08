<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head><script src="../assets/js/color-modes.js"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500&display=swap" rel="stylesheet">
    <meta name="generator" content="Hugo 0.122.0">
    <title>{{$title}}</title>

<link href="bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      body{
        background-image: url('bgloginreg.png');
        background-size: cover;
      }
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }

      .b-example-divider {
        width: 100%;
        height: 3rem;
        background-color: rgba(0, 0, 0, .1);
        border: solid rgba(0, 0, 0, .15);
        border-width: 1px 0;
        box-shadow: inset 0 .5em 1.5em rgba(0, 0, 0, .1), inset 0 .125em .5em rgba(0, 0, 0, .15);
      }

      .b-example-vr {
        flex-shrink: 0;
        width: 1.5rem;
        height: 100vh;
      }

      .bi {
        vertical-align: -.125em;
        fill: currentColor;
      }

      .nav-scroller {
        position: relative;
        z-index: 2;
        height: 2.75rem;
        overflow-y: hidden;
      }

      .nav-scroller .nav {
        display: flex;
        flex-wrap: nowrap;
        padding-bottom: 1rem;
        margin-top: -1px;
        overflow-x: auto;
        text-align: center;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
      }

      .btn-bd-primary {
        --bd-violet-bg: #712cf9;
        --bd-violet-rgb: 112.520718, 44.062154, 249.437846;

        --bs-btn-font-weight: 600;
        --bs-btn-color: var(--bs-white);
        --bs-btn-bg: var(--bd-violet-bg);
        --bs-btn-border-color: var(--bd-violet-bg);
        --bs-btn-hover-color: var(--bs-white);
        --bs-btn-hover-bg: #6528e0;
        --bs-btn-hover-border-color: #6528e0;
        --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
        --bs-btn-active-color: var(--bs-btn-hover-color);
        --bs-btn-active-bg: #5a23c8;
        --bs-btn-active-border-color: #5a23c8;
      }

      .bd-mode-toggle {
        z-index: 1500;
      }

      .bd-mode-toggle .dropdown-menu .active .bi {
        display: block !important;
      }

       .h3{
        justify-content: center;
        text-align: center;
       }

        .form-signin {
          position: relative;
          max-width: 530px;
          height: 380px;
          padding: 1rem;
          top: 200px;
          border: 1px solid #ccc;
          padding: 20px;
          font-family: Arial, sans-serif;
          font-size: 16px;
        }
          
        .input{
          margin-top: 10px;
        }

        .form-signin .form-floating:focus-within {
        z-index: 2;
        }

        .form-signin input[type="email"] {
        margin-bottom: -1px;
        border-bottom-right-radius: 0;
        border-bottom-left-radius: 0;
        }

        .form-signin input[type="password"] {
        margin-bottom: 10px;
        border-top-left-radius: 0;
        border-top-right-radius: 0;
        }

        .btn{
          width: 180px;
          float: right;
        }
        
    </style>

  </head>


<body>

<main class="form-signin w-80 m-auto">
        <form action="/register" method="post">
        @csrf
            <h1 class="h3 mb-5 fw-normal">Please sign in</h1>
    <div class="form-group mb-4">
      <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" id="username" placeholder="Username" required value="{{old('username')}}" >
        @error('username')
        <div class="invalid-feedback">
          {{$message}}
        </div>
        @enderror
      </div>
    <div class="form-group mb-4">
      <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Email" required value="{{old('email')}}">
      @error('email')
        <div class="invalid-feedback">
          {{$message}}
        </div>
        @enderror
    </div>
    <div class="form-group mb-4">
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="Password" placeholder="Password" required value="{{old('password')}}">
        @error('password')
        <div class="invalid-feedback">
          {{$message}}
        </div>
        @enderror
      </div>

      <p class="mt-2 mb-4 text-body-secondary"> sudah punya akun? <a href="/login">Login</a></p>
        <button class="btn btn-primary" type="submit">Sign In</button>

    <div class="bg-image"></div>
    
  </form>

</main>
<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

    </body>
</html>
