@auth
    <div class="menu-user">
        {{ auth()->user()->name }} ({{ auth()->user()->role === 'admin' ? 'Admin' : 'Pelanggan' }})
    </div>
@endauth

<a href="{{ route('catalog.index') }}">Katalog</a>

@auth
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('admin.products.index') }}">Kelola produk</a>
        <a href="{{ route('admin.pesanan.index') }}">Pesanan masuk</a>
        <a href="{{ route('admin.desain.index') }}">Semua desain</a>
    @else
        <a href="{{ route('desain.create') }}">Upload Desain</a>
        <a href="{{ route('desain.index') }}">Pengajuan desain saya</a>
        <a href="{{ route('pesanan.index') }}">Pesanan saya</a>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="menu-logout">Logout</button>
    </form>
@else
    <a href="{{ route('login') }}">Login</a>
@endauth