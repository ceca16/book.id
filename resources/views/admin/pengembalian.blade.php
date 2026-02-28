<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengembalian | Admin Buku.id</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7f6;
            margin: 0;
        }

        .container {
            padding: 30px 60px;
        }

        h2 {
            color: #1b4332;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15), 0 4px 8px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: #2d6a4f;
            color: white;
            text-align: center;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
        }

        table tbody tr:nth-child(even) {
            background: #f1fdf7;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            color: white;
        }

        .badge.pending { background: #ff9800; }
        .badge.returned { background: #4CAF50; }
        .badge.overdue { background: #d00000; }

        .btn-confirm {
            background: #4CAF50;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-confirm:hover {
            background: #45a049;
        }

        .btn-cancel {
            background: #999;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-cancel:hover {
            background: #888;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .alert.success {
            background: #d8f3dc;
            color: #1b4332;
        }

        .alert.error {
            background: #ffd6d6;
            color: #9d0208;
        }

        .info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-card {
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .info-card span {
            font-size: 32px;
        }

        .info-card h4 {
            margin: 0;
            color: #2d6a4f;
            font-size: 14px;
        }

        .info-card p {
            margin: 5px 0 0 0;
            color: #1b4332;
            font-size: 24px;
            font-weight: 600;
        }

        .page-actions {
            margin-bottom: 16px;
            display: flex;
            justify-content: flex-end;
        }

        .btn-print {
            background: #1b4332;
            color: #fff;
            padding: 8px 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-print:hover {
            background: #163626;
        }

        @media print {
            .navbar,
            .no-print {
                display: none !important;
            }
        }

    </style>
</head>

<body>

@include('admin.partials.nav')

<section class="hero">
    <div class="hero-text">
        <h1>Pengembalian Buku</h1>
        <p>Kelola pengembalian dan daftar tunggu buku perpustakaan</p>
    </div>
</section>

<div class="container">
    <div class="page-actions no-print">
        <button type="button" class="btn-print" onclick="window.print()">Cetak Laporan</button>
    </div>

    <section class="info">
        <div class="info-card">
            <span>📚</span>
            <div>
                <h4>Buku Tersedia</h4>
                <p>{{ $totalBooks ?? 0 }}</p>
            </div>
        </div>

        <div class="info-card">
            <span>👥</span>
            <div>
                <h4>Total User</h4>
                <p>{{ $totalUsers ?? 0 }}</p>
            </div>
        </div>

        <div class="info-card">
            <span>📝</span>
            <div>
                <h4>Peminjaman Aktif</h4>
                <p>{{ $activeBorrowings ?? 0 }}</p>
            </div>
        </div>

        <div class="info-card">
            <span>⏰</span>
            <div>
                <h4>Belum Dikembalikan</h4>
                <p>{{ $pendingReturns ?? 0 }}</p>
            </div>
        </div>
    </section>
    <h2 style="margin-top: 40px;">Data Pengembalian</h2>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama User</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if($data && count($data) > 0)
                    @foreach($data as $key => $borrowing)
                        <tr>
                            <td style="text-align: center;">{{ ($data->currentPage() - 1) * $data->perPage() + $key + 1 }}</td>
                            <td style="text-align: center;">{{ $borrowing->user->name ?? '-' }}</td>
                            <td style="text-align: center;">{{ $borrowing->book->title ?? '-' }}</td>
                            <td style="text-align: center;">{{ $borrowing->borrowed_date->format('d M Y') }}</td>
                            <td style="text-align: center;">{{ $borrowing->due_date->format('d M Y') }}</td>
                            <td style="text-align: center;">
                                @if($borrowing->due_date < now())
                                    <span class="badge overdue">Terlambat</span>
                                @else
                                    <span class="badge pending">Menunggu</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <div class="action-buttons">
                                    <form action="{{ route('admin.pengembalian.update', $borrowing->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn-confirm" onclick="return confirm('Konfirmasi pengembalian buku?')">Konfirmasi</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: #999;">Belum ada data pengembalian</td>
                    </tr>
                @endif
            </tbody>
        </table>
        
        @if($data && count($data) > 0)
            <div style="margin-top: 20px; text-align: center;">
                {{ $data->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    // Alert otomatis hilang
    setTimeout(function () {
        let alertBox = document.querySelector('.alert');
        if (alertBox) {
            alertBox.style.transition = "0.5s";
            alertBox.style.opacity = "0";
        }
    }, 3000);
</script>

</body>
</html>

