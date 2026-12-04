<nav class="navbar navbar-expand-lg main-navbar">
    <a href="{{ route('home') }}" class="navbar-brand">Al-Fuadi</a>
    <form class="form-inline mr-auto">
        <div class="nav-collapse">
            <ul class="navbar-nav">
                <li class="nav-item"><a href="{{ route('quran.index') }}" class="nav-link">Al-Quran</a></li>
                <li class="nav-item"><a href="{{ route('metode-alfuadi') }}" class="nav-link">Metode Al-Fuadi</a></li>
                <li class="nav-item"><a href="{{ route('courses.index') }}" class="nav-link">Kelas Online</a></li>
            </ul>
        </div>
    </form>
    <ul class="navbar-nav navbar-right">
        {{-- <li class="nav-item">
            <a href="javascript:void(0)" class="theme-toggle-btn" title="Ganti Tema">
                <x-lucide-moon class="theme-toggle-icon theme-toggle-moon" />
                <x-lucide-sun class="theme-toggle-icon theme-toggle-sun" />
            </a>
        </li> --}}
        @auth
            <li class="dropdown"><a href="#" data-toggle="dropdown"
                    class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                    <img alt="image" src="{{ asset('img/avatar/avatar-3.png') }}" class="rounded-circle mr-1">
                    <div class="d-sm-none d-lg-inline-block">{{ auth()->user()->name }}</div>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    @if (auth()->user()->roles !== 'user')
                        <a href="{{ route('dashboard') }}" class="dropdown-item has-icon">
                            <i class="fas fa-border-all"></i>Dashboard
                        </a>
                    @endif
                    <a href="{{ route('enrollments') }}" class="dropdown-item has-icon">
                        <i class="fas fa-chalkboard"></i> Kelas Saya
                    </a>
                    <a href="{{ route('exercise-level.index') }}" class="dropdown-item has-icon">
                        <i class="far fa-pen-to-square"></i> Latihan
                    </a>
                    <a href="{{ route('transactions.index') }}" class="dropdown-item has-icon">
                        <i class="fas fa-receipt"></i> Transaksi
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('profile') }}" class="dropdown-item has-icon">
                        <i class="far fa-user"></i> Profil
                    </a>
                    <a href="javascript:void(0)" class="dropdown-item has-icon" id="theme-toggle-btn" onclick="toggleTheme()">
                        <i class="fas fa-circle-half-stroke"></i> Ganti Tema
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item has-icon text-danger"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit()">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        @else
            <li>
                <a href="{{ route('login') }}" class="btn btn-primary">
                    </i> Masuk
                </a>
            </li>
        @endauth
    </ul>
    <ul class="navbar-nav">
        <li>
            <a href="#" data-toggle="sidebar" class="nav-link sidebar-gone-show"><i class="fas fa-bars"></i></a>
        </li>
    </ul>
</nav>
