<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YourPustaka Â· Formulir Peminjaman</title>
    <!-- Font Awesome 6 (free) for star icons, etc. -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: #f3f5f8;
            display: flex;
            justify-content: center;
            padding: 30px 20px;
        }

        .main-container {
            max-width: 1000px;
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* kartu utama (buku) */
        .card {
            background: white;
            border-radius: 24px;
            padding: 28px 32px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.05);
            border: 1px solid #eef1f5;
        }

        .book-header {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
            align-items: stretch;
            margin-bottom: 20px;
        }

        .book-cover-large {
            width: 190px;
            height: 270px;
            object-fit: cover;
            border-radius: 14px;
            border: 1px solid #d9e4ef;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            flex-shrink: 0;
        }

        .book-main {
            flex: 1;
            min-width: 260px;
        }

        .title-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
        }

        .title-section h1 {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #0b1a2f;
        }

        .author {
            font-size: 18px;
            color: #4a5f7a;
            margin-top: 6px;
            font-weight: 400;
        }

        .author strong {
            font-weight: 600;
            color: #1e3b5c;
        }

        .meta-tags {
            display: flex;
            gap: 16px;
            background: #f0f4fa;
            padding: 12px 22px;
            border-radius: 40px;
            align-items: center;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #1f3a57;
            font-weight: 500;
            font-size: 15px;
        }

        .meta-item i {
            font-size: 18px;
            color: #2c628b;
        }

        .rating-big {
            background: #faeec7;
            padding: 6px 16px;
            border-radius: 40px;
            font-weight: 600;
            color: #a57114;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 17px;
        }

        .rating-big i {
            color: #f5b342;
        }

        .detail-grid {
            display: flex;
            gap: 40px;
            margin: 28px 0 20px;
            border-top: 2px dashed #dae2ec;
            border-bottom: 2px dashed #dae2ec;
            padding: 20px 0;
        }

        .info-col {
            display: flex;
            gap: 32px;
            flex-wrap: wrap;
        }

        .info-chip {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f6f9ff;
            padding: 12px 24px;
            border-radius: 60px;
        }

        .info-chip .label {
            font-weight: 500;
            color: #566f8f;
        }

        .info-chip .value {
            font-weight: 700;
            font-size: 22px;
            color: #0c2b44;
        }

        .stock-badge {
            background: #ffe1df;
            color: #b13e34;
            font-weight: 700;
            padding: 8px 20px;
            border-radius: 60px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stock-badge i {
            font-size: 18px;
        }

        .sinopsis {
            background: #f6faff;
            padding: 24px 28px;
            border-radius: 28px;
            margin: 18px 0 8px;
        }

        .sinopsis h3 {
            font-size: 22px;
            font-weight: 600;
            color: #132e48;
            margin-bottom: 10px;
        }

        .sinopsis p {
            color: #2b425b;
            font-size: 16px;
            line-height: 1.5;
        }

        /* formulir peminjaman */
        .loan-form {
            background: white;
            border-radius: 24px;
            padding: 28px 32px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.05);
            border: 1px solid #eef1f5;
        }

        .loan-form h2 {
            font-size: 28px;
            font-weight: 650;
            color: #0b1a2f;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .loan-form h2 i {
            color: #2f6f9f;
        }

        .field {
            margin-bottom: 24px;
        }

        .field label {
            font-weight: 600;
            color: #1c3a5c;
            display: block;
            margin-bottom: 6px;
            font-size: 16px;
        }

        .field input {
            width: 100%;
            max-width: 420px;
            padding: 14px 20px;
            border: 2px solid #e0e8f2;
            border-radius: 18px;
            font-size: 16px;
            background: white;
            transition: 0.2s;
        }

        .field input:focus {
            border-color: #4878a6;
            outline: none;
        }

        .duration-options {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            background: #f2f7fe;
            padding: 20px 28px;
            border-radius: 30px;
            margin: 10px 0 20px;
        }

        .dur-item {
            display: flex;
            flex-direction: column;
            background: white;
            padding: 10px 20px 14px 20px;
            border-radius: 20px;
            min-width: 120px;
            border: 2px solid transparent;
            box-shadow: 0 4px 8px rgba(0,0,0,0.02);
            cursor: default;
        }

        .dur-item input[type="radio"] {
            accent-color: #1f6e9c;
            width: 18px;
            height: 18px;
            margin-bottom: 6px;
        }

        .dur-item .days {
            font-weight: 700;
            font-size: 20px;
            color: #0f3c5c;
        }

        .dur-item .badge {
            font-size: 13px;
            background: #deecfb;
            padding: 4px 8px;
            border-radius: 40px;
            font-weight: 600;
            color: #105079;
            display: inline-block;
            width: fit-content;
            margin-top: 6px;
        }

        .terms-check {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 30px 0 20px;
            background: #f1f6fb;
            padding: 18px 22px;
            border-radius: 24px;
        }

        .terms-check input {
            width: 22px;
            height: 22px;
            accent-color: #1d6f9c;
        }

        .terms-check label {
            font-size: 15px;
            color: #1b3d5e;
            line-height: 1.5;
        }

        .activate-warning {
            font-size: 13px;
            color: #6b7f99;
            background: #eef2f6;
            padding: 10px 20px;
            border-radius: 40px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .activate-warning i {
            color: #3f6b93;
        }

        /* submit + review panel */
        .review-panel {
            background: white;
            border-radius: 24px;
            padding: 28px 32px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.05);
            border: 1px solid #eef1f5;
        }

        .review-title {
            font-size: 26px;
            font-weight: 650;
            margin-bottom: 24px;
        }

        .rating-input-area {
            background: #f3f9ff;
            border-radius: 30px;
            padding: 24px;
        }

        .stars-select {
            display: flex;
            gap: 8px;
            margin: 16px 0 20px;
            font-size: 32px;
            color: #f5b342;
        }

        .stars-select i {
            cursor: pointer;
            transition: 0.1s;
        }

        .stars-select i:hover {
            transform: scale(1.1);
        }

        .review-textarea {
            width: 100%;
            border: 2px solid #d6e2f0;
            border-radius: 24px;
            padding: 18px;
            font-size: 16px;
            resize: vertical;
            background: white;
            margin: 16px 0 8px;
        }

        .char-count {
            text-align: right;
            font-size: 14px;
            color: #6583a5;
        }

        .btn {
            background: #1d5f8c;
            color: white;
            font-weight: 700;
            border: none;
            padding: 18px 42px;
            border-radius: 50px;
            font-size: 18px;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: background 0.2s;
            border: 1px solid #144b70;
            margin-top: 20px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .btn i {
            font-size: 20px;
        }

        .btn:hover {
            background: #134b73;
        }

        .btn-light {
            background: white;
            color: #1d5f8c;
            border: 2px solid #c9ddec;
            margin-left: 15px;
        }

        .btn-light:hover {
            background: #ebf3fb;
        }

        /* ulasan lain */
        .other-reviews {
            margin-top: 30px;
        }

        .review-card {
            background: #fafdff;
            border-radius: 20px;
            padding: 22px;
            border: 1px solid #e2ebf6;
        }

        .reviewer {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .reviewer-name {
            font-weight: 700;
            color: #153e5a;
            font-size: 18px;
        }

        .review-date {
            color: #788fa9;
            font-size: 14px;
        }

        .review-stars {
            color: #f5b342;
            margin: 6px 0 10px;
            font-size: 18px;
            letter-spacing: 2px;
        }

        .review-text {
            color: #264e72;
            font-size: 16px;
            padding-right: 20px;
        }

        footer {
            text-align: center;
            color: #667e9a;
            padding: 16px;
            font-size: 15px;
            border-top: 1px solid #d7e2ee;
            margin-top: 12px;
        }

        .windows-watermark {
            display: flex;
            align-items: center;
            gap: 5px;
            background: #f1f5f9;
            border-radius: 40px;
            padding: 4px 18px 4px 12px;
            font-size: 13px;
            color: #385d81;
            width: fit-content;
        }

        .windows-watermark i {
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .book-cover-large {
                width: 150px;
                height: 220px;
            }
        }
    </style>
</head>
<body>
<div class="main-container">
    @php
        $placeholder = 'data:image/svg+xml;base64,' . base64_encode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="260"><rect width="100%" height="100%" fill="#dbe7f3"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#6b7f96" font-size="18" font-family="Arial">No Cover</text></svg>'
        );
        $bookCoverUrl = $placeholder;
        $coverImage = trim((string) ($book->cover_image ?? ''));
        if ($coverImage !== '') {
            if (preg_match('/^(https?:\/\/|data:image)/i', $coverImage)) {
                $bookCoverUrl = $coverImage;
            } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($coverImage)) {
                $bookCoverUrl = asset('storage/' . $coverImage);
            } elseif (file_exists(public_path('storage/' . $coverImage))) {
                $bookCoverUrl = asset('storage/' . $coverImage);
            } elseif (file_exists(public_path($coverImage))) {
                $bookCoverUrl = asset($coverImage);
            }
        }
        $bookRating = is_numeric($book->rating ?? null) ? number_format((float) $book->rating, 1) : '-';
        $stock = (int) ($book->available_copies ?? 0);
        $stockLabel = $stock . ' Stok Tersedia';
        $hasActiveBorrowing = !empty($activeBorrowing);
        $canBorrow = $stock > 0 && !$hasActiveBorrowing;
    @endphp

    <!-- Kartu Buku (sesuai gambar pertama) -->
    <div class="card">
        <div class="book-header">
            <img src="{{ $bookCoverUrl }}" alt="Cover {{ $book->title ?? 'Buku' }}" class="book-cover-large" onerror="this.onerror=null;this.src='{{ $placeholder }}';">
            <div class="book-main">
                <div class="title-row">
                    <div class="title-section">
                        <h1>{{ $book->title ?? 'Tanpa Judul' }}</h1>
                        <div class="author">oleh <strong>{{ $book->author ?? '-' }}</strong></div>
                    </div>
                    <div class="rating-big">
                        <i class="fas fa-star"></i> {{ $bookRating }}/5
                    </div>
                </div>

                <div class="meta-tags" style="margin-top: 14px;">
                    <span class="meta-item"><i class="fas fa-tag"></i> {{ $book->category?->name ?? '-' }}</span>
                    <span class="meta-item"><i class="far fa-calendar-alt"></i> {{ $book->publication_year ?? '-' }}</span>
                    <span class="meta-item"><i class="fas fa-barcode"></i> {{ $book->isbn ?? '-' }}</span>
                    <span class="meta-item"><i class="fas fa-building"></i> {{ $book->publisher ?? '-' }}</span>
                </div>

                <div class="detail-grid">
                    <div class="info-col">
                        <div class="info-chip">
                            <span class="label"><i class="fas fa-file-alt"></i> Halaman</span>
                            <span class="value">{{ $book->pages ?? '-' }}</span>
                        </div>
                        <div class="info-chip">
                            <span class="label"><i class="fas fa-language"></i> Bahasa</span>
                            <span class="value">{{ $book->language ?? '-' }}</span>
                        </div>
                        <div class="stock-badge" style="{{ $stock > 0 ? 'background:#dff7e6;color:#206a34;' : '' }}">
                            <i class="fas fa-exclamation-circle"></i> {{ $stockLabel }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="sinopsis">
            <h3><i class="fas fa-feather-alt"></i> Sinopsis Buku</h3>
            <p>{{ $book->description ?: 'Belum ada deskripsi buku.' }}</p>
        </div>
    </div>
    <!-- FORM PEMINJAMAN (gambar kedua: Formulir Peminjaman) -->
    <div class="loan-form">
        <h2><i class="fas fa-pen-alt"></i> Formulir Peminjaman</h2>
        @if(session('success'))
            <div style="margin-bottom: 14px; padding: 10px 14px; background: #dff7e6; color: #206a34; border-radius: 10px;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="margin-bottom: 14px; padding: 10px 14px; background: #ffe8e8; color: #8f2d2d; border-radius: 10px;">
                {{ session('error') }}
            </div>
        @endif
        @if($hasActiveBorrowing)
            <div style="margin-bottom: 14px; padding: 10px 14px; background: #fff3d6; color: #8a5a10; border-radius: 10px;">
                Anda masih memiliki peminjaman aktif. Selesaikan/kembalikan buku terlebih dahulu sebelum meminjam buku lain.
            </div>
        @endif
        @if($errors->any())
            <div style="margin-bottom: 14px; padding: 10px 14px; background: #ffe8e8; color: #8f2d2d; border-radius: 10px;">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf
            <input type="hidden" name="book_id" value="{{ $book->id }}">

            <label style="font-weight:600; color:#1c3a5c; margin-bottom: 6px; display:block;">Durasi Peminjaman</label>
            <div class="duration-options">
                <div class="dur-item">
                    <input type="radio" name="duration" value="7" {{ old('duration', '7') == '7' ? 'checked' : '' }}>
                    <span class="days">7 Hari</span>
                    <span class="badge">Standard</span>
                </div>
                <div class="dur-item">
                    <input type="radio" name="duration" value="14" {{ old('duration') == '14' ? 'checked' : '' }}>
                    <span class="days">14 Hari</span>
                    <span class="badge">Disarankan</span>
                </div>
                <div class="dur-item">
                    <input type="radio" name="duration" value="30" {{ old('duration') == '30' ? 'checked' : '' }}>
                    <span class="days">30 Hari</span>
                    <span class="badge">Extended</span>
                </div>
            </div>

            <div class="terms-check">
                <input type="checkbox" id="terms" name="terms" value="1" {{ old('terms', 1) ? 'checked' : '' }}>
                <label for="terms">Saya menyetujui Syarat dan Ketentuan peminjaman buku dari YourPustaka. Saya akan mengembalikan buku tepat waktu dan menjaga kondisi buku dengan baik.</label>
            </div>
            <button class="btn" type="submit" {{ $canBorrow ? '' : 'disabled' }} style="{{ $canBorrow ? '' : 'opacity:0.6; cursor:not-allowed;' }}">
                <i class="fas fa-paper-plane"></i>
                {{ $stock <= 0 ? 'Stok Habis' : ($hasActiveBorrowing ? 'Masih Ada Peminjaman Aktif' : 'Ajukan Peminjaman') }}
            </button>
        </form>
    </div>

    <!-- BAGIAN ULASAN & RATING (gambar ketiga & keempat digabung) -->
    <div class="review-panel">
        <div class="review-title">
            <i class="fas fa-star-half-alt" style="color: #e2a336;"></i> Ulasan & Rating Buku
        </div>

        <!-- berikan rating -->
        <div class="rating-input-area">
            <span style="font-weight:600; font-size: 18px;">Berikan Rating 1 / 5</span>
            <div class="stars-select">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <span style="font-weight:500;">Tulis Ulasan Anda (Opsional)</span>
            <textarea class="review-textarea" rows="3" placeholder="Bagikan pengalaman Anda membaca buku ini..."></textarea>
            <div class="char-count">0/500 karakter</div>

            <div style="display: flex; gap: 15px; align-items: center; margin-top: 12px;">
                <button class="btn" style="padding: 14px 36px;"><i class="fas fa-pen-fancy"></i> Kirim Ulasan</button>
                <span class="windows-watermark"><i class="fab fa-windows"></i> Activate Windows</span>
            </div>
        </div>

        <!-- ULASAN DARI PEMBACA LAIN (gambar keempat) -->
        <div class="other-reviews">
            <h3 style="font-size: 22px; margin-bottom: 18px; color: #153f5c;"><i class="fas fa-users"></i> Ulasan dari Pembaca Lain</h3>
            @forelse($reviews as $review)
                <div class="review-card" style="margin-bottom: 14px;">
                    <div class="reviewer">
                        <span class="reviewer-name">{{ $review->user->name ?? 'User' }}</span>
                        <span class="review-date">{{ optional($review->created_at)->format('d F Y') }}</span>
                    </div>
                    <div class="review-stars">
                        {!! str_repeat('<i class="fas fa-star"></i>', (int) ($review->rating ?? 0)) !!}
                        {!! str_repeat('<i class="far fa-star"></i>', max(0, 5 - (int) ($review->rating ?? 0))) !!}
                    </div>
                    <div class="review-text">
                        {{ $review->review ?: '-' }}
                    </div>
                </div>
            @empty
                <div class="review-card">
                    <div class="review-text">Belum ada ulasan untuk buku ini.</div>
                </div>
            @endforelse
            <!-- watermark kecil embed di sini sesuai gambar (opsional) -->
            <div style="margin-top: 22px; font-size: 14px; color: #8099b5; display: flex; gap: 12px; align-items: center;">
                <span>Â© 2024 YourPustaka - Perpustakaan Online Terbaik. All rights reserved.</span>
                <span class="windows-watermark"><i class="fab fa-windows"></i> Activate Windows</span>
            </div>
        </div>
    </div>

    <!-- footer bawah untuk konsistensi -->
    <footer>
        <i class="far fa-copyright"></i> 2024 YourPustaka - Perpustakaan Online Terbaik. All rights reserved. 
        <span style="margin-left: 10px;"><i class="fab fa-windows"></i> Activate Windows Â· Settings</span>
    </footer>
</div>
</body>
</html>

