<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil - buku.id</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/user/dashboard.css') }}">
    <style>
        .profile-editor {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 6px 24px rgba(19, 41, 30, 0.08);
            padding: 1.25rem;
            display: grid;
            grid-template-columns: 180px minmax(0, 1fr);
            gap: 1.5rem;
            align-items: start;
        }

        .photo-panel {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .photo-panel img {
            width: 170px;
            height: 170px;
            object-fit: cover;
            border-radius: 14px;
            border: 2px solid #e4ece8;
        }

        .photo-tip {
            font-size: 0.8rem;
            color: #6b8e6b;
            line-height: 1.5;
        }

        .profile-form {
            display: grid;
            gap: 1rem;
        }

        .form-group label {
            display: block;
            color: #1b4332;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="file"] {
            width: 100%;
            border: 1px solid #d7e5dc;
            border-radius: 10px;
            padding: 0.7rem 0.85rem;
            background: #f9fcfa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2d6a4f;
            box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.12);
            background: #fff;
        }

        .error {
            color: #b02a37;
            font-size: 0.83rem;
            margin-top: 0.3rem;
            display: inline-block;
        }

        .btn-group {
            display: flex;
            gap: 0.7rem;
            flex-wrap: wrap;
        }

        .btn-update,
        .btn-cancel {
            border: none;
            border-radius: 10px;
            padding: 0.7rem 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .btn-update {
            background: #2d6a4f;
            color: #fff;
        }

        .btn-update:hover {
            background: #1b4332;
        }

        .btn-cancel {
            background: #8ea99a;
            color: #fff;
        }

        .btn-cancel:hover {
            background: #6f8b7c;
        }

        .alert.success {
            background: #d4edda;
            color: #155724;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        @media (max-width: 800px) {
            .profile-editor {
                grid-template-columns: 1fr;
            }

            .photo-panel img {
                width: 140px;
                height: 140px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>User Panel</h2>
        <ul>
            <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="{{ request()->routeIs('koleksi') ? 'active' : '' }}"><a href="{{ route('koleksi') }}">Koleksi</a></li>
            <li class="{{ request()->routeIs('riwayat') ? 'active' : '' }}"><a href="{{ route('riwayat') }}">Peminjaman</a></li>
            <li class="{{ request()->routeIs('profile') ? 'active' : '' }}"><a href="{{ route('profile') }}">Profil</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Edit Profil</h1>
            <p>Perubahan tersimpan langsung ke database akun Anda.</p>
        </div>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        <div class="profile-editor">
            <div class="photo-panel">
                <img id="profilePreview" src="{{ $user->profile_photo_url }}" alt="Foto Profil">
                <p class="photo-tip">Unggah foto dengan ukuran maksimal 2MB dan format gambar.</p>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="profile-form">
                @csrf
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
                    @error('name')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890">
                    @error('phone')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="profile_photo">Ubah Foto Profil</label>
                    <input type="file" name="profile_photo" id="profile_photo" accept="image/*">
                    @error('profile_photo')<span class="error">{{ $message }}</span>@enderror
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-update">Simpan Perubahan</button>
                    <a href="{{ route('profile') }}" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const photoInput = document.getElementById('profile_photo');
        const preview = document.getElementById('profilePreview');

        photoInput.addEventListener('change', function(event) {
            const file = event.target.files && event.target.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
            }
        });
    </script>
</body>
</html>
