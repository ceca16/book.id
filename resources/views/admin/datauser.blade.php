<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data User | Buku.id</title>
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

        .badge.admin { background: #1b4332; }
        .badge.petugas { background: #40916c; }
        .badge.user { background: #74c69d; }

        .btn-delete {
            background: #d00000;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-delete:hover {
            background: #9d0208;
        }

        .btn-edit {
            background: #4CAF50;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
        }

        .btn-edit:hover {
            background: #45a049;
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

        .filter-buttons {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }

        .filter-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-filter {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #2d6a4f;
            color: #2d6a4f;
            background: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-filter:hover {
            background: #ecf8f2;
        }

        .btn-filter.active {
            background: #2d6a4f;
            color: #fff;
        }

        .btn-add-petugas {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 8px;
            background: #2d6a4f;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-add-petugas:hover {
            background: #1b4332;
        }

        .page-actions {
            margin-bottom: 16px;
            display: flex;
            justify-content: flex-end;
        }

        .btn-print {
            padding: 8px 14px;
            border-radius: 8px;
            border: none;
            background: #1b4332;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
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

<div class="container">
    <h2>Data User</h2>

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
        <div class="page-actions no-print">
            <button type="button" class="btn-print" onclick="window.print()">Cetak Laporan</button>
        </div>

        <div class="filter-buttons no-print">
            <div class="filter-group">
                <a href="{{ route('admin.datauser') }}"
                   class="btn-filter {{ ($role ?? 'all') === 'all' ? 'active' : '' }}">
                    Semua
                </a>
                <a href="{{ route('admin.datauser', ['role' => 'user']) }}"
                   class="btn-filter {{ ($role ?? 'all') === 'user' ? 'active' : '' }}">
                    User
                </a>
                <a href="{{ route('admin.datauser', ['role' => 'petugas']) }}"
                   class="btn-filter {{ ($role ?? 'all') === 'petugas' ? 'active' : '' }}">
                    Petugas
                </a>
            </div>

            @if(($role ?? 'all') === 'petugas')
                <a href="{{ route('admin.petugas.create') }}" class="btn-add-petugas">+ Tambah Petugas</a>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $key => $user)
                <tr>
                    <td>{{ $users->firstItem() + $key }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->role }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            @if($user->role === 'user')
                                <form action="{{ route('admin.user.destroy', $user->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirmDelete()"
                                      style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-delete">Hapus</button>
                                </form>
                            @else
                                <button class="btn-delete" disabled style="background: #cccccc; cursor: not-allowed;">Hapus</button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px;">Tidak ada data user</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <br>
        <div style="margin-top: 20px; display: flex; justify-content: center;">
            {{ $users->links() }}
        </div>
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

    function confirmDelete() {
        return confirm("Yakin ingin menghapus user ini?");
    }
</script>

</body>
</html>
