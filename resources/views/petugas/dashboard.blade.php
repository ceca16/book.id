<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Buku.id</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
</head>
<body>

@include('admin.partials.nav')

<section class="hero">
    <div class="hero-text">
        <h1>
            Selamat Datang, {{ auth()->user()->username }}
        </h1>

        <p>
            @if(auth()->user()->role == 'admin')
                Anda login sebagai Admin.
            @else
                Anda login sebagai Petugas.
            @endif
        </p>

        <a href="{{ route('koleksi') }}" class="btn-hijau">
            Lihat Koleksi
        </a>
    </div>
</section>

<section class="info">
    <div class="info-card">
        <span>📚</span>
        <div>
            <h4>Buku Tersedia</h4>
            <p>{{ $availableCopies }} Buku</p>
        </div>
    </div>

    <div class="info-card">
        <span>👥</span>
        <div>
            <h4>Total User</h4>
            <p>{{ $totalUsers }} User</p>
        </div>
    </div>

    <div class="info-card">
        <span>📝</span>
        <div>
            <h4>Riwayat Peminjaman</h4>
            <p>{{ $totalBorrowings }} Peminjaman</p>
        </div>
    </div>
</section>

</body>
</html>
