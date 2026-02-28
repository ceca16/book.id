<nav class="navbar">
    <div class="logo">
        <img src="https://cdn-icons-png.flaticon.com/512/29/29302.png">
        <span>Buku.id</span>
    </div>

    <ul class="menu">
        <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}">Beranda</a>
        </li>

        <li class="{{ request()->routeIs('admin.databuku') ? 'active' : '' }}">
            <a href="{{ route('admin.databuku') }}">Data Buku</a>
        </li>

        @if(auth()->user() && auth()->user()->role === 'admin')
            <li class="{{ request()->routeIs('admin.datauser') ? 'active' : '' }}">
                <a href="{{ route('admin.datauser') }}">Data User</a>
            </li>
        @endif

        <li class="{{ request()->routeIs('admin.peminjaman') ? 'active' : '' }}">
            <a href="{{ route('admin.peminjaman') }}">Peminjaman</a>
        </li>

        @if(auth()->user() && in_array(auth()->user()->role, ['admin', 'petugas'], true))
            <li class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <a href="{{ route('admin.categories.index') }}">Kategori</a>
            </li>
        @endif

        <li class="{{ request()->routeIs('admin.pengembalian') ? 'active' : '' }}">
            <a href="{{ route('admin.pengembalian') }}">Pengembalian</a>
        </li>

    </ul>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</nav>
