<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User - Admin</title>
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
            max-width: 600px;
            margin: 0 auto;
        }

        h2 {
            color: #1b4332;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #333;
            font-weight: 500;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            box-sizing: border-box;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        select:focus {
            outline: none;
            border-color: #2d6a4f;
            box-shadow: 0 0 5px rgba(45, 106, 79, 0.3);
        }

        .form-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn-save {
            flex: 1;
            background: #2d6a4f;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.3s;
        }

        .btn-save:hover {
            background: #1b4332;
        }

        .btn-cancel {
            flex: 1;
            background: #d00000;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }

        .btn-cancel:hover {
            background: #9d0208;
        }

        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .alert.error {
            background: #ffd6d6;
            color: #9d0208;
            border-left: 4px solid #d00000;
        }

        .error-message {
            color: #d00000;
            font-size: 12px;
            margin-top: 5px;
        }

        .form-group.has-error input {
            border-color: #d00000;
        }
    </style>
</head>

<body>

@include('admin.partials.nav')

<div class="container">
    <h2>Edit User</h2>

    @if($errors->any())
        <div class="alert error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 5px 0 0 20px; padding: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('admin.user.update', $user->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama User</label>
                <input type="text" value="{{ $user->name }}" disabled>
                <small style="color: #666; margin-top: 5px; display: block;">Hanya Role yang dapat diubah</small>
            </div>

            <div class="form-group {{ $errors->has('role') ? 'has-error' : '' }}">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                    <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @if($errors->has('role'))
                    <div class="error-message">{{ $errors->first('role') }}</div>
                @endif
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn-save">Simpan Perubahan</button>
                <a href="{{ route('admin.datauser') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
