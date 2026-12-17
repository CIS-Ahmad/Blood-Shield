<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand fw-bold fs-4" href="/">
            <i class="bi bi-heart-pulse-fill me-2"></i>
            Blood Shield
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">

            <ul class="navbar-nav ms-auto gap-lg-2 align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('donors.*') ? 'active' : '' }}"
                        href="{{ route('donors.index') }}">
                        Donors
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('donations.*') ? 'active' : '' }}"
                        href="{{ route('donations.index') }}">
                        Donations
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('storage') ? 'active' : '' }}"
                        href="{{ route('storage') }}">
                        Blood Storage
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blood-requests.*') ? 'active' : '' }}"
                        href="{{ route('blood-requests.index') }}">
                        Blood Requests
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admins.*') ? 'active' : '' }}"
                        href="{{ route('admins.index') }}">
                        <i class="bi bi-shield-lock me-1"></i>
                        Admins
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                        About Us
                    </a>
                </li>

            </ul>
            <div class="d-flex align-items-center gap-2 ms-lg-3 mt-3 mt-lg-0">

                {{-- User profile --}}
                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill"
                    style="background: rgba(255,255,255,0.15);">

                    <i class="bi bi-person-circle fs-5 text-white"></i>

                    <span class="text-white fw-semibold">
                        {{ session('username') }}
                    </span>
                </div>

                {{-- Logout --}}
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-light rounded-pill px-3 py-2 fw-semibold text-danger">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </div>
</nav>
