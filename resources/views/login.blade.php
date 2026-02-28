<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - buku.id</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="container">

    <div class="left">
        <img src="{{ asset('aset/R-removebg-preview.png') }}" alt="Membaca Buku">
    </div>

    <div class="right">
        <div class="login-box">
            <h2>Login buku.id</h2>

            @if($errors->any())
                <p class="error">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('login.process') }}">
                @csrf

                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Login</button>

                <p class="text">
                    Belum punya akun?
                    <a href="{{ route('signup') }}">Daftar</a>
                </p>
            </form>
        </div>
    </div>

</div>

</body>
</html>
