<nav class="navbar" id="navbar">
    <div class="navbar-container">
        <a href="{{ route('homee') }}" class="navbar-brand">
            <div class="logo-placeholder">📚</div>
        </a>
        <ul class="navbar-menu" id="navbarMenu">
            <li><a href="{{ route('homee') }}" class="nav-link {{ request()->routeIs('homee') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('katalog') }}" class="nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}">Katalog</a></li>
            <li><a href="{{ route('pinjam') }}" class="nav-link {{ request()->routeIs('pinjam') ? 'active' : '' }}">Pinjam</a></li>
            <li><a href="{{ route('kembali') }}" class="nav-link {{ request()->routeIs('kembali') ? 'active' : '' }}">Kembali</a></li>
            <li><a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a></li>
        </ul>
        <div class="navbar-auth">
            @auth
                <div class="user-dropdown" id="userDropdown">
                    <button class="user-btn" onclick="toggleDropdown()">
                        <span class="user-avatar">{{ strtolower(substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <span>▾</span>
                    </button>
                    <div class="dropdown-menu" id="dropdownMenu">
                        <a href="#" class="dropdown-item">Profil Saya</a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item logout-btn">LOG OUT</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('homee') }}" class="btn-homee">
            @endauth
        </div>
        <button class="hamburger" id="hamburger" onclick="toggleMobileMenu()">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>