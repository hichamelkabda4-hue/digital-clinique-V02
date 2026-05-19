<!-- NAVBAR -->
<nav class="navbar-custom d-flex justify-content-between align-items-center">
    <div class="nav-left">
        <h4 class="brand-title">
            <span class="brand-accent"></span>
            <span class="brand-name"></span>
            <span class="brand-accent"></span>
        </h4>
    </div>

    <!-- Hamburger mobile -->
    <div class="hamburger d-md-none" onclick="toggleMobileMenu()">
        <i class="bi bi-list"></i>
    </div>

    <!-- Dropdown PC -->
    <div class="nav-right d-none d-md-flex">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none" id="userDropdown"
                onclick="toggleDropdown(event)">
                <img src="{{ asset('images/imageUser.jpg') }}" alt="User" class="profile-pic me-2">
                <span class="fw-semibold">
                    @auth
                        {{ strtoupper(Auth::user()->nom) . ' ' . ucfirst(strtolower(Auth::user()->prenom)) }}
                    @endauth
                </span>
                <i class="bi bi-caret-down-fill ms-1"></i>
            </a>

            <ul class="dropdown-menu" id="dropdownMenu">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i> Mon profil</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i> Paramètres du compte</a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a href="#" class="dropdown-item text-danger"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- MENU MOBILE -->
<div class="mobile-menu" id="mobileMenu">
    <div class="logo-container">
        <div class="logo-container-custom">
            <div class="logo-box">
                <img src="{{ asset('images/tooth.svg') }}" alt="">
            </div>
            <div class="logo-text">
                <h5>Digital</h5>
                <span>Majda Bouzalmad</span>
                <small>Cabinet Dentaire</small>
            </div>
            <span class="close-btn" onclick="toggleMobileMenu()">&times;</span>
        </div>

    </div>
    <div class="user-name">
        @auth
            {{ strtoupper(Auth::user()->nom) . ' ' . ucfirst(strtolower(Auth::user()->prenom)) }}
        @endauth
    </div>
    <a href="{{route('dashboard')}}"><i class="bi bi-house-door"></i> Accueil</a>
    <a href="{{route('indexRDV')}}"><i class="bi bi-calendar-event"></i> Rendez-vous</a>
    <a href="{{route('indexPatients')}}"><i class="bi bi-people"></i> Patients</a>
    <hr class="dropdown-divider">
    <a href="#"><i class="bi bi-person"></i> Mon profil</a>
    <a href="#"><i class="bi bi-gear"></i> Paramètres du compte</a>
    <a href="#" class="text-danger"
        onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
    </a>
    <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
</div>
