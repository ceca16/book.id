<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YourPustaka - Detail Peminjaman</title>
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

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 12px 24px;
            border-radius: 50px;
            border: 1px solid #eef1f5;
        }

        .breadcrumb a {
            color: #4878a6;
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb i {
            color: #8ba0bb;
            font-size: 12px;
        }

        .breadcrumb .active {
            color: #1c3a5c;
            font-weight: 600;
        }

        .card {
            background: white;
            border-radius: 24px;
            padding: 28px 32px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.05);
            border: 1px solid #eef1f5;
        }

        .alert-success {
            background: #dff7e6;
            color: #206a34;
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 16px;
            font-weight: 500;
        }

        .alert-error {
            background: #ffe8e8;
            color: #8f2d2d;
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 16px;
            font-weight: 500;
        }

        .status-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 18px;
        }

        .status-badge.active {
            background: #dff7e6;
            color: #206a34;
        }

        .status-badge.pending {
            background: #fff3d6;
            color: #b87c1b;
        }

        .status-badge.completed {
            background: #e6f0ff;
            color: #2c5282;
        }

        .status-badge.late {
            background: #ffe1df;
            color: #b13e34;
        }

        .loan-id {
            font-size: 15px;
            color: #6583a5;
            background: #f0f4fa;
            padding: 8px 20px;
            border-radius: 40px;
        }

        .loan-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
            margin: 24px 0;
        }

        .info-card {
            background: #f8fbfe;
            border-radius: 20px;
            padding: 18px;
            border: 1px solid #e2ebf6;
        }

        .info-card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: #566f8f;
        }

        .info-card-value {
            font-size: 24px;
            font-weight: 700;
            color: #0b1a2f;
            margin-bottom: 4px;
        }

        .info-card-sub {
            color: #7a93b0;
            font-size: 13px;
        }

        .progress-section {
            background: #f0f4fa;
            border-radius: 30px;
            padding: 20px;
            margin: 20px 0;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .progress-title {
            font-weight: 600;
            color: #1c3a5c;
        }

        .progress-days {
            font-weight: 700;
            color: #2c628b;
        }

        .progress-bar-container {
            height: 12px;
            background: #d9e4ef;
            border-radius: 30px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #2c628b, #4a90b5);
            border-radius: 30px;
        }

        .progress-stats {
            display: flex;
            justify-content: space-between;
            color: #4a5f7a;
            font-size: 13px;
            margin-top: 10px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .book-detail-row {
            display: flex;
            gap: 25px;
            padding: 20px 0;
            border-top: 2px dashed #dae2ec;
            border-bottom: 2px dashed #dae2ec;
            flex-wrap: wrap;
        }

        .book-cover-small {
            width: 100px;
            height: 140px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #d9e4ef;
            flex-shrink: 0;
        }

        .book-info-compact {
            flex: 1;
        }

        .book-info-compact h2 {
            font-size: 24px;
            color: #0b1a2f;
            margin-bottom: 8px;
        }

        .book-meta-compact {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            color: #566f8f;
            margin: 10px 0;
        }

        .book-meta-compact span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .timeline {
            margin: 26px 0;
        }

        .timeline-title {
            font-size: 20px;
            font-weight: 600;
            color: #1c3a5c;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .timeline-item {
            display: flex;
            gap: 16px;
            margin-bottom: 16px;
        }

        .timeline-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid;
            flex-shrink: 0;
        }

        .timeline-icon.completed {
            background: #dff7e6;
            border-color: #206a34;
            color: #206a34;
        }

        .timeline-icon.current {
            background: #e6f0ff;
            border-color: #2c5282;
            color: #2c5282;
        }

        .timeline-icon.late {
            background: #ffe1df;
            border-color: #b13e34;
            color: #b13e34;
        }

        .timeline-content {
            flex: 1;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2ebf6;
        }

        .timeline-item:last-child .timeline-content {
            border-bottom: none;
        }

        .timeline-date {
            font-size: 13px;
            color: #7a93b0;
            margin-bottom: 4px;
        }

        .timeline-event {
            font-weight: 600;
            color: #1c3a5c;
            margin-bottom: 4px;
        }

        .timeline-desc {
            color: #4a5f7a;
            font-size: 14px;
        }

        .fine-alert {
            background: #ffe1df;
            border-radius: 16px;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            margin: 15px 0;
        }

        .fine-amount {
            font-size: 24px;
            font-weight: 700;
            color: #b13e34;
        }

        .terms-panel {
            background: #f6f9ff;
            border-radius: 20px;
            padding: 20px;
            margin: 16px 0;
        }

        .terms-panel h4 {
            color: #1c3a5c;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .terms-list {
            list-style: none;
        }

        .terms-list li {
            margin-bottom: 8px;
            color: #4a5f7a;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .btn {
            background: #1d5f8c;
            color: white;
            font-weight: 600;
            border: none;
            padding: 12px 26px;
            border-radius: 50px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #144b70;
        }

        .btn-outline {
            background: white;
            color: #1d5f8c;
            border: 2px solid #c9ddec;
        }

        footer {
            text-align: center;
            color: #667e9a;
            padding: 16px;
            font-size: 14px;
            border-top: 1px solid #d7e2ee;
            margin-top: 8px;
        }

        @media (max-width: 768px) {
            .status-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .main-container {
                max-width: 100%;
                gap: 0;
            }

            .card {
                box-shadow: none;
                border: none;
                padding: 0;
            }

            .breadcrumb,
            .no-print,
            footer {
                display: none !important;
            }
        }
    </style>
</head>
<body>
<div class="main-container">
    @php
        $book = $borrowing->book;
        $user = $borrowing->user;

        $statusConfig = [
            'pending' => ['class' => 'pending', 'icon' => 'fa-clock', 'text' => 'Menunggu Konfirmasi Admin'],
            'borrowed' => ['class' => 'active', 'icon' => 'fa-book-open', 'text' => 'Sedang Dipinjam'],
            'overdue' => ['class' => 'late', 'icon' => 'fa-exclamation-triangle', 'text' => 'Terlambat'],
            'returned' => ['class' => 'completed', 'icon' => 'fa-check-circle', 'text' => 'Selesai / Dikembalikan'],
        ];
        $currentStatus = $statusConfig[$effectiveStatus] ?? $statusConfig['pending'];

        $coverUrl = 'data:image/svg+xml;base64,' . base64_encode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="140"><rect width="100%" height="100%" fill="#dbe7f3"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#6b7f96" font-size="12" font-family="Arial">No Cover</text></svg>'
        );
        if (!empty($book?->cover_image)) {
            if (preg_match('/^(https?:\/\/|data:image)/i', $book->cover_image)) {
                $coverUrl = $book->cover_image;
            } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($book->cover_image)) {
                $coverUrl = asset('storage/' . $book->cover_image);
            } elseif (file_exists(public_path('storage/' . $book->cover_image))) {
                $coverUrl = asset('storage/' . $book->cover_image);
            } elseif (file_exists(public_path($book->cover_image))) {
                $coverUrl = asset($book->cover_image);
            }
        }

        $progress = $totalDays > 0 ? min(100, ($elapsedDays / $totalDays) * 100) : 0;
        $phone = $notesMeta['phone'] ?? '-';
        $termsAgreedAt = !empty($notesMeta['terms_agreed_at']) ? \Carbon\Carbon::parse($notesMeta['terms_agreed_at'])->format('d M Y H:i') : $borrowing->created_at->format('d M Y H:i');
    @endphp

    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Beranda</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('riwayat') }}">Riwayat</a>
        <i class="fas fa-chevron-right"></i>
        <span class="active">Detail Peminjaman {{ $loanCode }}</span>
    </div>

    <div class="card">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <div class="status-header">
            <div class="status-badge {{ $currentStatus['class'] }}">
                <i class="fas {{ $currentStatus['icon'] }}"></i>
                {{ $currentStatus['text'] }}
            </div>
            <div class="loan-id">
                <i class="fas fa-hashtag"></i> {{ $loanCode }}
            </div>
        </div>

        <div class="loan-info-grid">
            <div class="info-card">
                <div class="info-card-header">
                    <i class="fas fa-calendar-check"></i>
                    <h3>Tanggal Peminjaman</h3>
                </div>
                <div class="info-card-value">{{ $borrowing->borrowed_date->format('d M Y') }}</div>
                <div class="info-card-sub">Dibuat {{ $borrowing->created_at->format('d M Y H:i') }}</div>
            </div>

            <div class="info-card">
                <div class="info-card-header">
                    <i class="fas fa-calendar-times"></i>
                    <h3>Batas Pengembalian</h3>
                </div>
                <div class="info-card-value">{{ $borrowing->due_date->format('d M Y') }}</div>
                <div class="info-card-sub">{{ $totalDays }} hari masa pinjam</div>
            </div>

            <div class="info-card">
                <div class="info-card-header">
                    <i class="fas fa-hourglass-half"></i>
                    <h3>Sisa Waktu</h3>
                </div>
                <div class="info-card-value" style="color: {{ $effectiveStatus === 'overdue' ? '#b13e34' : '#206a34' }}">
                    @if($effectiveStatus === 'returned')
                        Selesai
                    @elseif($effectiveStatus === 'pending')
                        Menunggu
                    @elseif($effectiveStatus === 'overdue')
                        Terlambat {{ $daysLate }} hari
                    @else
                        {{ $remainingDays }} hari lagi
                    @endif
                </div>
                <div class="info-card-sub">
                    @if($effectiveStatus === 'pending')
                        Menunggu persetujuan admin
                    @elseif($effectiveStatus === 'overdue')
                        Denda berjalan Rp {{ number_format($fineAmount, 0, ',', '.') }}
                    @else
                        Kembalikan tepat waktu
                    @endif
                </div>
            </div>
        </div>

        @if($effectiveStatus === 'borrowed' || $effectiveStatus === 'overdue')
            <div class="progress-section">
                <div class="progress-header">
                    <span class="progress-title"><i class="fas fa-chart-line"></i> Progress Masa Peminjaman</span>
                    <span class="progress-days">Hari ke-{{ $elapsedDays }}/{{ $totalDays }}</span>
                </div>
                <div class="progress-bar-container">
                    <div class="progress-bar-fill" style="width: {{ $progress }}%;"></div>
                </div>
                <div class="progress-stats">
                    <span><i class="fas fa-play"></i> Mulai: {{ $borrowing->borrowed_date->format('d M Y') }}</span>
                    <span><i class="fas fa-flag-checkered"></i> Jatuh tempo: {{ $borrowing->due_date->format('d M Y') }}</span>
                </div>
            </div>
        @endif

        <div class="book-detail-row">
            <img src="{{ $coverUrl }}" alt="Cover Buku" class="book-cover-small">
            <div class="book-info-compact">
                <h2>{{ $book->title ?? '-' }}</h2>
                <div class="book-meta-compact">
                    <span><i class="fas fa-user-pen"></i> {{ $book->author ?? '-' }}</span>
                    <span><i class="fas fa-building"></i> {{ $book->publisher ?? '-' }}</span>
                    <span><i class="fas fa-barcode"></i> {{ $book->isbn ?? '-' }}</span>
                </div>
                <div class="book-meta-compact">
                    <span><i class="fas fa-tag"></i> {{ $book->category->name ?? '-' }}</span>
                    <span><i class="fas fa-file-alt"></i> {{ $book->pages ?? '-' }} halaman</span>
                </div>
            </div>
        </div>

        <div style="margin: 20px 0; background: #f8fbfe; padding: 20px; border-radius: 20px;">
            <h3 style="display: flex; align-items: center; gap: 10px; color: #1c3a5c; margin-bottom: 15px;">
                <i class="fas fa-user-circle"></i> Informasi Peminjam
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <div style="color: #566f8f; font-size: 14px;">Nama Lengkap</div>
                    <div style="font-weight: 600; color: #0b1a2f;">{{ $user->name ?? '-' }}</div>
                </div>
                <div>
                    <div style="color: #566f8f; font-size: 14px;">Email</div>
                    <div style="font-weight: 600; color: #0b1a2f;">{{ $user->email ?? '-' }}</div>
                </div>
                <div>
                    <div style="color: #566f8f; font-size: 14px;">Nomor Telepon</div>
                    <div style="font-weight: 600; color: #0b1a2f;">{{ $phone }}</div>
                </div>
            </div>
        </div>

        <div class="timeline">
            <div class="timeline-title">
                <i class="fas fa-history"></i> Timeline Peminjaman
            </div>

            <div class="timeline-item">
                <div class="timeline-icon completed">
                    <i class="fas fa-check"></i>
                </div>
                <div class="timeline-content">
                    <div class="timeline-date">{{ $borrowing->created_at->format('d M Y H:i') }}</div>
                    <div class="timeline-event">Peminjaman Diajukan</div>
                    <div class="timeline-desc">Pengajuan peminjaman berhasil dibuat.</div>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-icon {{ $effectiveStatus === 'returned' ? 'completed' : ($effectiveStatus === 'overdue' ? 'late' : 'current') }}">
                    <i class="fas {{ $effectiveStatus === 'returned' ? 'fa-check' : ($effectiveStatus === 'pending' ? 'fa-clock' : 'fa-book') }}"></i>
                </div>
                <div class="timeline-content">
                    <div class="timeline-date">{{ $borrowing->borrowed_date->format('d M Y H:i') }}</div>
                    <div class="timeline-event">{{ $effectiveStatus === 'pending' ? 'Menunggu Konfirmasi Admin' : 'Buku Dipinjam' }}</div>
                    <div class="timeline-desc">
                        {{ $effectiveStatus === 'pending' ? 'Permintaan peminjaman sedang menunggu persetujuan admin.' : 'Buku sedang berada pada peminjam.' }}
                    </div>
                </div>
            </div>

            @if($effectiveStatus === 'returned')
                <div class="timeline-item">
                    <div class="timeline-icon completed">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-date">{{ optional($borrowing->returned_date)->format('d M Y H:i') }}</div>
                        <div class="timeline-event">Buku Dikembalikan</div>
                        <div class="timeline-desc">Peminjaman selesai dan buku telah kembali.</div>
                    </div>
                </div>
            @endif
        </div>

        @if($effectiveStatus === 'overdue')
            <div class="fine-alert">
                <i class="fas fa-exclamation-circle" style="font-size: 24px;"></i>
                <div style="flex: 1;">
                    <strong>Peminjaman melewati batas waktu.</strong><br>
                    <span>Denda Rp {{ number_format($finePerDay, 0, ',', '.') }} per hari keterlambatan.</span>
                </div>
                <div class="fine-amount">Rp {{ number_format($fineAmount, 0, ',', '.') }}</div>
            </div>
        @endif

        <div class="terms-panel">
            <h4><i class="fas fa-file-signature"></i> Persetujuan Peminjaman</h4>
            <ul class="terms-list">
                <li><i class="fas fa-check-circle" style="color: #206a34;"></i> Mengembalikan buku tepat waktu</li>
                <li><i class="fas fa-check-circle" style="color: #206a34;"></i> Menjaga kondisi buku tetap baik</li>
                <li><i class="fas fa-check-circle" style="color: #206a34;"></i> Membayar denda jika terlambat</li>
            </ul>
            <div style="margin-top: 8px; font-size: 13px; color: #7a93b0;">
                <i class="fas fa-clock"></i> Disetujui pada {{ $termsAgreedAt }}
            </div>
        </div>

        <div class="no-print" style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 20px;">
            <a href="{{ route('riwayat') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali ke Riwayat</a>
            @if($effectiveStatus === 'returned')
                <a href="{{ route('peminjaman.show', $borrowing->book_id) }}" class="btn"><i class="fas fa-book"></i> Pinjam Buku Lain</a>
            @else
                <button type="button" class="btn" disabled style="opacity:0.6; cursor:not-allowed;">
                    <i class="fas fa-lock"></i> Kembalikan Buku Dulu
                </button>
            @endif
            <button type="button" class="btn btn-outline" onclick="window.print()"><i class="fas fa-print"></i> Cetak Detail</button>
        </div>
    </div>

    <footer>
        <i class="far fa-copyright"></i> 2024 YourPustaka - Perpustakaan Online.
    </footer>
</div>
</body>
</html>
