<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Koleksi Buku - Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/user/dashboard.css') }}">
</head>
<body>

    <!-- SIDEBAR -->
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
            <h1>Koleksi Buku 📚</h1>
            <p>Jelajahi koleksi buku kami dan temukan buku favorit Anda</p>
        </div>

        <div class="search-filter-section">
            <input type="text" placeholder="Cari buku berdasarkan judul atau penulis..." class="search-input">
            <select class="filter-select">
                <option value="">Semua Kategori</option>
                <option value="fiksi">Fiksi</option>
                <option value="nonfiksi">Non-Fiksi</option>
                <option value="teknologi">Teknologi</option>
                <option value="sejarah">Sejarah</option>
            </select>
        </div>

        <div class="books-section">
            @if(isset($books) && $books->isEmpty())
                <div class="empty-state">
                    <p>📖 Tidak ada buku dalam koleksi</p>
                </div>
            @elseif(isset($books))
                <div class="book-list">
                    @foreach($books as $book)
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
                            <img src="{{ $coverUrl }}" alt="Cover {{ $book->title }}" onerror="this.onerror=null;this.src='{{ $placeholder }}';">
                            <h4>{{ $book->title }}</h4>
                            <span>{{ $book->author ?? '-' }}</span>
                            <div class="rating">{!! str_repeat('⭐', intval($book->rating ?? 4)) !!}</div>
                            <button class="btn-pinjam" onclick="pinjam('{{ $book->id }}')" {{ $book->available_copies > 0 ? '' : 'disabled' }}>{{ $book->available_copies > 0 ? 'Pinjam' : 'Tidak Tersedia' }}</button>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <p>📖 Belum ada data buku</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        function pinjam(bookId) {
            window.location.href = '/peminjaman/' + bookId;
        }
    </script>
</body>
</html>
