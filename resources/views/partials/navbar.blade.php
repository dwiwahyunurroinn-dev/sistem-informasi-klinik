<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <button
                    class="nav-link border-0 bg-transparent"
                    type="button"
                    data-lte-toggle="sidebar"
                    aria-label="Buka atau tutup sidebar"
                >
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            @auth
                <li class="nav-item d-flex align-items-center me-3">
                    <img
                        src="{{ asset('adminLte/assets/img/user2-160x160.jpg') }}"
                        class="rounded-circle shadow me-2"
                        width="32"
                        height="32"
                        alt=""
                    >

                    <span class="d-none d-md-inline">
                        {{ Auth::user()->name }}
                    </span>
                </li>

                <li class="nav-item d-flex align-items-center">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="btn btn-outline-secondary btn-sm"
                        >
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Logout
                        </button>
                    </form>
                </li>
            @endauth
        </ul>
    </div>
</nav>
