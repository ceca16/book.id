<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - buku.id</title>
    <link rel="stylesheet" href="{{ asset('css/signup.css') }}">
</head>
<body>

<div class="container">

    <div class="left">
        <div class="overlay">
            <h1>buku.id</h1>
            <p>Mulai perjalanan membacamu hari ini</p>
        </div>
    </div>

    <div class="right">
        <div class="signup-box">
            <h2>Sign Up</h2>

            @if ($errors->any())
                <p class="error">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="/signup">
    @csrf

           <input type="text" name="name" placeholder="Nama Lengkap">
           <input type="text" name="username" placeholder="Username">
           <input type="email" name="email" placeholder="Email">
           <input type="password" name="password" placeholder="Password">
           <input type="password" name="password_confirmation" placeholder="Ulangi Password">

           <button type="submit">Daftar</button>
          </form>

            <p class="login-link">
                Sudah punya akun? <a href="/login">Login</a>
            </p>
        </div>
    </div>

</div>

</body>
</html>
