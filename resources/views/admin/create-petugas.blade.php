<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Petugas - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7f6;
            margin: 0;
            padding: 0;
        }

        .container {
            padding: 30px 60px;
            max-width: 680px;
            margin: 0 auto;
        }

        h2 {
            color: #1b4332;
            margin-bottom: 20px;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
        }

        input:focus {
            outline: none;
            border-color: #2d6a4f;
            box-shadow: 0 0 5px rgba(45, 106, 79, 0.25);
        }

        .error {
            margin-top: 4px;
            font-size: 12px;
            color: #d00000;
        }

        .alert {
            padding: 12px;
            margin-bottom: 16px;
            border-radius: 8px;
            background: #ffd6d6;
            color: #9d0208;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
        }

        .btn-save,
        .btn-back {
            flex: 1;
            text-align: center;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-save {
            background: #2d6a4f;
            color: #fff;
        }

        .btn-save:hover {
            background: #1b4332;
        }

        .btn-back {
            background: #b7b7b7;
            color: #fff;
        }
    </style>
</head>
<body>
@include('admin.partials.nav')

<div class="container">
    <h2>Tambah Akun Petugas</h2>

    @if($errors->any())
        <div class="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 6px 0 0 20px; padding: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('admin.petugas.store') }}">
            @csrf
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required>
                @error('username')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="phone">No Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
                @error('phone')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                @error('password')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <div class="actions">
                <button type="submit" class="btn-save">Simpan Petugas</button>
                <a href="{{ route('admin.datauser', ['role' => 'petugas']) }}" class="btn-back">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
