<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori | Buku.id</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
    <style>
        .actions{display:flex;gap:8px;justify-content:center}
        .page-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
        .head-actions{display:flex;gap:8px;align-items:center}
        .btn-print{padding:8px 12px;background:#1b4332;color:#fff;border:none;border-radius:4px;cursor:pointer;font-weight:600}
        .btn-print:hover{background:#163626}
        @media print {
            .navbar,
            .no-print { display:none !important; }
        }
    </style>
</head>
<body>
@include('admin.partials.nav')
<div style="padding:40px;max-width:1000px;margin:0 auto;">
    @if(session('success'))<div style="background:#d4edda;padding:12px;border-radius:4px;margin-bottom:16px;text-align:center">{{ session('success') }}</div>@endif
    <div class="page-head">
        <h1>Kelola Kategori</h1>
        <div class="head-actions no-print">
            <button type="button" class="btn-print" onclick="window.print()">Cetak Laporan</button>
            <a href="{{ route('admin.categories.create') }}" style="padding:8px 12px;background:#4caf50;color:#fff;border-radius:4px;text-decoration:none">+ Tambah Kategori</a>
        </div>
    </div>

    @if($categories->count())
    <table style="width:100%;border-collapse:collapse">
        <thead><tr style="background:#f5f5f5"><th style="padding:10px;text-align:center">ID</th><th style="padding:10px;text-align:center">Nama</th><th style="padding:10px;text-align:center">Slug</th><th style="padding:10px;text-align:center">Aksi</th></tr></thead>
        <tbody>
        @foreach($categories as $cat)
            <tr style="border-bottom:1px solid #eee">
                <td style="padding:10px;text-align:center">{{ $cat->id }}</td>
                <td style="padding:10px;text-align:center">{{ $cat->name }}</td>
                <td style="padding:10px;text-align:center">{{ $cat->slug }}</td>
                <td style="padding:10px;text-align:center">
                    <div class="actions">
                        <a href="{{ route('admin.categories.edit', $cat->id) }}" style="padding:6px 10px;background:#4caf50;color:#fff;border-radius:4px;text-decoration:none">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button style="padding:6px 10px;background:#f44336;color:#fff;border:none;border-radius:4px;cursor:pointer">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px">{{ $categories->links() }}</div>
    @else
        <p>Tidak ada kategori. <a href="{{ route('admin.categories.create') }}">Tambah kategori</a></p>
    @endif
</div>
</body>
</html>
