<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kategori - Perpustakaan</title>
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
            <h1>Kategori: {{ $category->name }} 📚</h1>
            <p>{{ $category->description ?? 'Daftar buku dalam kategori ini' }}</p>
        </div>

        <div class="search-filter-section">
            <input type="text" placeholder="Cari buku dalam kategori..." class="search-input">
        </div>

        <div class="books-section">
            @if(isset($books) && $books->isEmpty())
                <div class="empty-state">
                    <p>📖 Tidak ada buku dalam kategori ini</p>
                </div>
            @elseif(isset($books))
                <div class="book-list">
                    @foreach($books as $book)
                        @php
                            $placeholder = 'https://via.placeholder.com/200x260?text=No+Cover';
                            $coverUrl = $placeholder;
                            if(!empty($book->cover_image)) {
                                if(preg_match('/^(https?:\/\/|data:image)/', $book->cover_image)) {
                                    $coverUrl = $book->cover_image;
                                } elseif(\Illuminate\Support\Facades\Storage::disk('public')->exists($book->cover_image)) {
                                    $coverUrl = asset('storage/' . $book->cover_image);
                                } elseif(file_exists(public_path($book->cover_image))) {
                                    $coverUrl = asset($book->cover_image);
                                }
                            }
                        @endphp
                        <div class="book-card">
                            <img src="{{ $coverUrl }}" alt="Cover {{ $book->title }}">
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
            alert('Meminta peminjaman buku ID: ' + bookId + ' 📚');
        }
    </script>
</body>
</html>
