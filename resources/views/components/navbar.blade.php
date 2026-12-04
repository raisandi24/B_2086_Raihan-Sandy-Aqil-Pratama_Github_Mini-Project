@php($username = auth()->user()->name ?? 'Mahasiswa')

<header class="topbar">
    <div class="topbar-inner">
        <a href="{{ route('dashboard') }}" class="brand"><span class="brand-mark">♻</span><span>SAMDA<small>BANK SAMPAH KAMPUS</small></span></a>
        <button class="mobile-menu" id="mobileMenu" aria-label="Buka navigasi">☰</button>
        <nav class="main-nav" id="mainNav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('pengelolaan') }}" class="{{ request()->routeIs('pengelolaan') ? 'active' : '' }}">Pengelolaan</a>
            <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">Profil</a>
        </nav>
        <div class="top-user"><span class="user-avatar">{{ strtoupper(substr($username, 0, 1)) }}</span><span>{{ $username }}</span><form action="{{ route('logout') }}" method="POST" style="display:inline">@csrf<button type="submit" title="Keluar" class="logout-link" style="border:0;background:none;cursor:pointer">↪</button></form></div>
    </div>
</header>
