<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil - buku.id</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/user/dashboard.css') }}">
    <style>
        .alert.success {
            background: #d4edda;
            color: #155724;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            transition: opacity 0.3s ease;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(320px, 1fr);
            gap: 1.5rem;
        }

        .panel {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 6px 24px rgba(19, 41, 30, 0.08);
            padding: 1.25rem;
        }

        .profile-card {
            grid-column: 2;
            grid-row: 1 / span 2;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .profile-top {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }

        .photo-stack {
            width: 140px;
            flex: 0 0 140px;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .photo-stack img {
            width: 140px;
            height: 140px;
            border-radius: 14px;
            object-fit: cover;
            border: 2px solid #e4ece8;
        }

        .btn-edit {
            display: inline-block;
            text-align: center;
            text-decoration: none;
            background: #2d6a4f;
            color: #fff;
            padding: 0.65rem 0.8rem;
            border-radius: 10px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .btn-edit:hover {
            background: #1b4332;
        }

        .identity {
            flex: 1;
            display: grid;
            gap: 0.75rem;
        }

        .info-row {
            background: #f7faf8;
            border: 1px solid #e7f0eb;
            border-radius: 10px;
            padding: 0.65rem 0.8rem;
        }

        .info-row .label {
            display: block;
            font-size: 0.78rem;
            color: #6b8e6b;
            margin-bottom: 0.2rem;
        }

        .info-row .value {
            color: #1b4332;
            font-weight: 600;
            word-break: break-word;
        }

        .intro-card h2,
        .history-card h2 {
            color: #1b4332;
            margin-bottom: 0.8rem;
            font-size: 1.1rem;
        }

        .intro-card p {
            color: #4e6e5b;
            font-size: 0.92rem;
            line-height: 1.6;
        }

        .history-group {
            margin-bottom: 1rem;
        }

        .history-group h3 {
            color: #2d6a4f;
            font-size: 0.95rem;
            margin-bottom: 0.55rem;
        }

        .history-group .book-list {
            margin-top: 0.5rem;
        }

        .history-group .book-card .status-text {
            font-size: 0.78rem;
            color: #5f7f6b;
            margin-bottom: 0.5rem;
            min-height: 16px;
        }

        .empty-history {
            color: #6b8e6b;
            font-size: 0.92rem;
        }

        .book-detail-modal {
            position: fixed;
            inset: 0;
            background: rgba(8, 15, 11, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 1rem;
        }

        .book-detail-modal.show {
            display: flex;
        }

        .book-detail-content {
            background: #fff;
            border-radius: 14px;
            width: min(760px, 100%);
            padding: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.22);
        }

        .book-detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }

        .book-detail-header h3 {
            color: #1b4332;
            font-size: 1.05rem;
        }

        .close-modal {
            border: none;
            border-radius: 8px;
            background: #e9f2ec;
            color: #1b4332;
            padding: 0.4rem 0.55rem;
            cursor: pointer;
            font-weight: 600;
        }

        .book-detail-body {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 1rem;
        }

        .book-detail-cover {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e5efe9;
        }

        .book-detail-meta p {
            margin-bottom: 0.45rem;
            color: #2f4f2f;
            line-height: 1.5;
        }

        .book-detail-meta .label {
            color: #6b8e6b;
            font-weight: 600;
            margin-right: 0.3rem;
        }

        .book-detail-desc {
            background: #f8fbf9;
            border: 1px solid #e3ede7;
            border-radius: 10px;
            padding: 0.7rem;
            min-height: 86px;
            margin-top: 0.45rem;
            white-space: pre-line;
        }

        @media (max-width: 1100px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }

            .profile-card {
                grid-column: auto;
                grid-row: auto;
            }
        }

        @media (max-width: 600px) {
            .profile-top {
                flex-direction: column;
            }

            .photo-stack {
                width: 100%;
                max-width: 220px;
            }

            .book-detail-body {
                grid-template-columns: 1fr;
            }

            .book-detail-cover {
                max-width: 210px;
                height: 280px;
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
            <h1>Profil Saya</h1>
            <p>Informasi akun dan riwayat peminjaman Anda.</p>
        </div>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        <div class="profile-grid">
            <section class="panel intro-card">
                <h2>Favorit</h2>
                <p>
                    Bagian ini menampilkan ringkasan buku favorit Anda
                    dan aktivitas buku yang paling sering Anda akses.
                </p>
            </section>

            <section class="panel profile-card">
                <div class="profile-top">
                    <div class="photo-stack">
                        <img src="{{ $user->profile_photo_url }}" alt="Foto Profil">
                        <a href="{{ route('profile.edit') }}" class="btn-edit">Edit Profil</a>
                    </div>

                    <div class="identity">
                        <div class="info-row">
                            <span class="label">Nama</span>
                            <span class="value">{{ $user->name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Email</span>
                            <span class="value">{{ $user->email }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Nomor Telepon</span>
                            <span class="value">{{ $user->phone ?? '-' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Akun Dibuat</span>
                            <span class="value">{{ optional($user->created_at)->format('d M Y') ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="panel history-card">
                <h2>Riwayat Aktivitas Buku</h2>

                <div class="history-group">
                    <h3>Buku Dipinjam</h3>
                    @if($borrowings->isEmpty())
                        <p class="empty-history">Belum ada riwayat peminjaman.</p>
                    @else
                        <div class="book-list">
                            @foreach($borrowings as $b)
                                @php
                                    $book = $b->book;
                                    $coverUrl = 'https://via.placeholder.com/200x260?text=No+Cover';
                                    if ($book && !empty($book->cover_image)) {
                                        if (preg_match('/^https?:\/\//', $book->cover_image)) {
                                            $coverUrl = $book->cover_image;
                                        } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($book->cover_image)) {
                                            $coverUrl = asset('storage/' . $book->cover_image);
                                        } elseif (file_exists(public_path($book->cover_image))) {
                                            $coverUrl = asset($book->cover_image);
                                        }
                                    }
                                @endphp
                                <div class="book-card">
                                    <img src="{{ $coverUrl }}" alt="{{ $book->title ?? 'Buku' }}">
                                    <h4>{{ $book->title ?? 'Buku tidak ditemukan' }}</h4>
                                    <span>{{ $book->author ?? '-' }}</span>
                                    <div class="rating">{!! str_repeat('&#11088;', intval($book->rating ?? 0)) !!}</div>
                                    <p class="status-text">{{ ucfirst($b->status) }} | {{ optional($b->borrowed_date)->format('d M Y') ?? '-' }}</p>
                                    @if($book)
                                        <button
                                            class="btn-pinjam btn-detail"
                                            type="button"
                                            data-title="{{ $book->title }}"
                                            data-author="{{ $book->author ?? '-' }}"
                                            data-rating="{{ intval($book->rating ?? 0) }}"
                                            data-status="{{ ucfirst($b->status) }} | {{ optional($b->borrowed_date)->format('d M Y') ?? '-' }}"
                                            data-description="{{ $book->description ?? 'Tidak ada deskripsi.' }}"
                                            data-cover="{{ $coverUrl }}"
                                        >
                                            Lihat Buku
                                        </button>
                                    @else
                                        <button class="btn-pinjam" disabled>Tidak Tersedia</button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="history-group">
                    <h3>Buku Pernah Dilihat</h3>
                    @if(!isset($viewedBooks) || $viewedBooks->isEmpty())
                        <p class="empty-history">Belum ada buku yang dilihat.</p>
                    @else
                        <div class="book-list">
                            @foreach($viewedBooks as $book)
                                @php
                                    $coverUrl = 'https://via.placeholder.com/200x260?text=No+Cover';
                                    if (!empty($book->cover_image)) {
                                        if (preg_match('/^https?:\/\//', $book->cover_image)) {
                                            $coverUrl = $book->cover_image;
                                        } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($book->cover_image)) {
                                            $coverUrl = asset('storage/' . $book->cover_image);
                                        } elseif (file_exists(public_path($book->cover_image))) {
                                            $coverUrl = asset($book->cover_image);
                                        }
                                    }
                                @endphp
                                <div class="book-card">
                                    <img src="{{ $coverUrl }}" alt="{{ $book->title }}">
                                    <h4>{{ $book->title }}</h4>
                                    <span>{{ $book->author ?? '-' }}</span>
                                    <div class="rating">{!! str_repeat('&#11088;', intval($book->rating ?? 0)) !!}</div>
                                    <p class="status-text">Terakhir dilihat</p>
                                    <button
                                        class="btn-pinjam btn-detail"
                                        type="button"
                                        data-title="{{ $book->title }}"
                                        data-author="{{ $book->author ?? '-' }}"
                                        data-rating="{{ intval($book->rating ?? 0) }}"
                                        data-status="Terakhir dilihat"
                                        data-description="{{ $book->description ?? 'Tidak ada deskripsi.' }}"
                                        data-cover="{{ $coverUrl }}"
                                    >
                                        Lihat Buku
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>

    <div class="book-detail-modal" id="bookDetailModal" aria-hidden="true">
        <div class="book-detail-content">
            <div class="book-detail-header">
                <h3>Detail Buku</h3>
                <button type="button" class="close-modal" id="closeBookDetail">Tutup</button>
            </div>
            <div class="book-detail-body">
                <img src="https://via.placeholder.com/200x260?text=No+Cover" alt="Cover Buku" class="book-detail-cover" id="modalBookCover">
                <div class="book-detail-meta">
                    <p><span class="label">Judul:</span><span id="modalBookTitle">-</span></p>
                    <p><span class="label">Penulis:</span><span id="modalBookAuthor">-</span></p>
                    <p><span class="label">Rating:</span><span id="modalBookRating">-</span></p>
                    <p><span class="label">Status:</span><span id="modalBookStatus">-</span></p>
                    <div class="book-detail-desc" id="modalBookDescription">-</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const successAlert = document.querySelector('.alert.success');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                setTimeout(() => successAlert.remove(), 300);
            }, 5000);
        }

        const detailModal = document.getElementById('bookDetailModal');
        const closeBookDetail = document.getElementById('closeBookDetail');
        const modalBookCover = document.getElementById('modalBookCover');
        const modalBookTitle = document.getElementById('modalBookTitle');
        const modalBookAuthor = document.getElementById('modalBookAuthor');
        const modalBookRating = document.getElementById('modalBookRating');
        const modalBookStatus = document.getElementById('modalBookStatus');
        const modalBookDescription = document.getElementById('modalBookDescription');
        const detailButtons = document.querySelectorAll('.btn-detail');

        const openDetailModal = (button) => {
            const title = button.dataset.title || '-';
            const author = button.dataset.author || '-';
            const rating = Number(button.dataset.rating || 0);
            const status = button.dataset.status || '-';
            const description = button.dataset.description || 'Tidak ada deskripsi.';
            const cover = button.dataset.cover || 'https://via.placeholder.com/200x260?text=No+Cover';

            modalBookCover.src = cover;
            modalBookTitle.textContent = title;
            modalBookAuthor.textContent = author;
            modalBookRating.textContent = rating > 0 ? '⭐'.repeat(rating) : '-';
            modalBookStatus.textContent = status;
            modalBookDescription.textContent = description;

            detailModal.classList.add('show');
            detailModal.setAttribute('aria-hidden', 'false');
        };

        const closeDetailModal = () => {
            detailModal.classList.remove('show');
            detailModal.setAttribute('aria-hidden', 'true');
        };

        detailButtons.forEach((button) => {
            button.addEventListener('click', () => openDetailModal(button));
        });

        closeBookDetail.addEventListener('click', closeDetailModal);
        detailModal.addEventListener('click', (event) => {
            if (event.target === detailModal) {
                closeDetailModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && detailModal.classList.contains('show')) {
                closeDetailModal();
            }
        });
    </script>
</body>
</html>
