<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User - Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/user/dashboard.css') }}">

</head>
<body>

    <div class="sidebar">
        <h2>📚 User Panel</h2>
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

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="header">
            <h1>Selamat Datang, User 👋</h1>
            <p>{{ date('d F Y', strtotime('now')) }}</p>
        </div>

        <!-- CARD INFO -->
        <div class="cards-container">
            <div class="card-info">
                <div class="card-icon">📕</div>
                <div class="card-text">
                    <h3>3</h3>
                    <p>Buku Dipinjam</p>
                </div>
            </div>
            <div class="card-info">
                <div class="card-icon">📚</div>
                <div class="card-text">
                    <h3>10</h3>
                    <p>Total Riwayat</p>
                </div>
            </div>
            <div class="card-info">
                <div class="card-icon">⚠️</div>
                <div class="card-text">
                    <h3>0</h3>
                    <p>Denda</p>
                </div>
            </div>
        </div>

        <section class="books-section">
            <h2>Buku Populer</h2>
            <div class="book-list">
                @forelse($books as $book)
                    @php
                        $placeholder = 'data:image/svg+xml;base64,' . base64_encode(
                            '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="260"><rect width="100%" height="100%" fill="#e7efe3"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#6b8368" font-size="16" font-family="Arial">No Cover</text></svg>'
                        );
                        $coverUrl = $placeholder;
                        $coverImage = trim((string) ($book->cover_image ?? ''));

                        if ($coverImage !== '') {
                            if (preg_match('/^(https?:\/\/|data:image)/i', $coverImage)) {
                                $coverUrl = $coverImage;
                            } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($coverImage)) {
                                $coverUrl = asset('storage/' . $coverImage);
                            } elseif (file_exists(public_path('storage/' . $coverImage))) {
                                $coverUrl = asset('storage/' . $coverImage);
                            } elseif (file_exists(public_path($coverImage))) {
                                $coverUrl = asset($coverImage);
                            }
                        }
                    @endphp
                    <div class="book-card">
                        <img src="{{ $coverUrl }}" alt="{{ $book->title }}" onerror="this.onerror=null;this.src='{{ $placeholder }}';">
                        <h4>{{ $book->title }}</h4>
                        <span>{{ $book->author ?? '-' }}</span>
                        <div class="rating">{!! str_repeat('⭐', intval($book->rating ?? 0)) !!}</div>
                        <button class="btn-pinjam" onclick="pinjam('{{ $book->id }}')">Pinjam</button>
                    </div>
                @empty
                    <p>Tidak ada buku populer saat ini.</p>
                @endforelse
            </div>
        </section>
    </div>

    <script>
        function pinjam(bookId) {
            window.location.href = '/peminjaman/' + bookId;
        }
    </script>

</body>
</html>
