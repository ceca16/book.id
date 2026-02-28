<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku | Buku.id</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
    <style>
        .page-actions {
            margin-bottom: 20px;
            display: flex;
            justify-content: flex-end;
        }

        .btn-print {
            padding: 10px 20px;
            background-color: #1b4332;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
        }

        .btn-print:hover {
            background-color: #163626;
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
        <h1>Data Buku</h1>
        <p>Kelola koleksi buku perpustakaan</p>
    </div>
</section>

<div style="padding: 40px; max-width: 1200px; margin: 0 auto;">
    <div class="page-actions no-print">
        <button type="button" class="btn-print" onclick="window.print()">Cetak Laporan</button>
    </div>

    @if (session('success'))
        <div style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <a href="{{ route('admin.book.create') }}" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; cursor: pointer; border-radius: 4px; text-decoration: none; display: inline-block; font-weight: 500;">+ Tambah Buku</a>
    </div>

    @if ($books->count() > 0)
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f0f0f0; border-bottom: 2px solid #333;">
                    <th style="padding: 12px; text-align: center;">ID</th>                    <th style="padding: 12px; text-align: center;">Cover</th>                    <th style="padding: 12px; text-align: center;">Judul</th>
                    <th style="padding: 12px; text-align: center;">Penulis</th>
                    <th style="padding: 12px; text-align: center;">Penerbit</th>
                    <th style="padding: 12px; text-align: center;">Kategori</th>
                    <th style="padding: 12px; text-align: center;">Tahun</th>
                    <th style="padding: 12px; text-align: center;">Stok</th>
                    <th style="padding: 12px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $book)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 12px; text-align: center;">{{ $book->id }}</td>
                        <td style="padding: 12px; text-align: center;"><img src="{{
    $book->cover_image
        ? (preg_match('/^(https?:\/\/|data:image)/', $book->cover_image)
            ? $book->cover_image
            : asset('storage/' . $book->cover_image))
        : 'https://via.placeholder.com/60x90?text=No+Cover'
}}" alt="cover" style="height:60px; object-fit:cover; border-radius:4px;" /></td>
                        <td style="padding: 12px; text-align: center;">{{ $book->title }}</td>
                        <td style="padding: 12px; text-align: center;">{{ $book->author }}</td>
                        <td style="padding: 12px; text-align: center;">{{ $book->publisher }}</td>
                        <td style="padding: 12px; text-align: center;">{{ $book->category?->name ?? 'Belum Dikategorikan' }}</td>
                        <td style="padding: 12px; text-align: center;">{{ $book->publication_year }}</td>
                        <td style="padding: 12px; text-align: center;">{{ $book->total_copies }}</td>
                        <td style="padding: 12px; text-align: center;">
                            <a href="{{ route('admin.book.edit', $book->id) }}" style="padding: 6px 12px; background-color: #4CAF50; color: white; border: none; cursor: pointer; border-radius: 4px; text-decoration: none; display: inline-block;">Edit</a>
                            <form action="{{ route('admin.book.destroy', $book->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="padding: 6px 12px; background-color: #f44336; color: white; border: none; cursor: pointer; border-radius: 4px; margin-left: 6px;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 20px; text-align: center;">
            {{ $books->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 40px; background-color: #f9f9f9; border-radius: 8px;">
            <p style="font-size: 18px; color: #666;">Belum ada data buku. <a href="{{ route('admin.book.create') }}" style="color: #4CAF50; text-decoration: none;">Tambah buku baru</a></p>
        </div>
    @endif
</div>

</body>
</html>
