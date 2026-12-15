<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img
                src="{{ asset('adminLte/assets/img/AdminLTELogo.png') }}"
                alt=""
                class="brand-image opacity-75 shadow"
            >
            <span class="brand-text fw-light">Master Praktikum</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Navigasi utama">
            <ul class="nav sidebar-menu flex-column">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer" aria-hidden="true"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @if (in_array(auth()->user()->role, ['admin', 'registration']))
                    <li class="nav-item">
                        <a href="{{ route('pasien.index') }}"
                           class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people" aria-hidden="true"></i>
                            <p>Data Pasien</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('pendaftaran.index') }}"
                           class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clipboard-check" aria-hidden="true"></i>
                            <p>Pendaftaran</p>
                        </a>
                    </li>
                @endif

                @if (in_array(auth()->user()->role, ['admin', 'registration']))
                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}"
                           class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-bar-graph" aria-hidden="true"></i>
                            <p>Laporan</p>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('dokter.index') }}"
                           class="nav-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-badge" aria-hidden="true"></i>
                            <p>Data Dokter</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('poli.index') }}"
                           class="nav-link {{ request()->routeIs('poli.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-hospital" aria-hidden="true"></i>
                            <p>Data Poli</p>
                        </a>
                    </li>
                @endif

                @if (in_array(auth()->user()->role, ['admin', 'doctor']))
                    <li class="nav-item">
                        <a href="{{ route('jadwal.index') }}"
                           class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-calendar-week" aria-hidden="true"></i>
                            <p>Jadwal Dokter</p>
                        </a>
                    </li>
                @endif

                @if (in_array(auth()->user()->role, ['admin', 'registration']))
                    <li class="nav-item">
                        <a href="{{ route('laporan.pendaftaran.index') }}"
                           class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-bar-graph" aria-hidden="true"></i>
                            <p>Laporan Pendaftaran</p>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
