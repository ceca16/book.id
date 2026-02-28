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
            <h1>Riwayat Peminjaman 📚</h1>
            <p>Daftar semua buku yang pernah Anda pinjam</p>
        </div>

        <div class="search-filter-section">
            <input type="text" placeholder="Cari riwayat berdasarkan judul..." class="search-input">
        </div>

        <div class="books-section">
            @if(isset($borrowings) && $borrowings->isEmpty())
                <div class="empty-state">
                    <p>📖 Anda belum meminjam buku apapun</p>
                </div>
            @elseif(isset($borrowings))
                <div class="book-list">
                    @foreach($borrowings as $b)
                        @php
                            $book = $b->book;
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
                            <div class="dates">
                                <small>Dipinjam: {{ $b->borrowed_date->format('d M Y') }}</small><br>
                                <small>Jatuh tempo: {{ $b->due_date->format('d M Y') }}</small>
                                @if($b->returned_date)
                                    <br><small>Dikembalikan: {{ $b->returned_date->format('d M Y') }}</small>
                                @endif
                            </div>
                            <div class="status {{ $b->status }}">{{ ucfirst($b->status) }}</div>
                            <a href="{{ route('peminjaman.detail', $b->id) }}" class="btn-pinjam">Detail Peminjaman</a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <p>📖 Belum ada data peminjaman</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        function pinjam(bookId) {
            // simple client-side feedback; integrate with actual borrow flow later
            alert('Meminta peminjaman buku ID: ' + bookId + ' 📚');
        }
    </script>
></body>
</html>
