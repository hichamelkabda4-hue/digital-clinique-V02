<!-- SIDEBAR PC -->
<nav class="sidebar" id="sidebar" style="min-height:100%;">
    <button class="toggle-btn" onclick="toggleSidebar()" ><i class="bi bi-list"></i></button>

    <!-- LOGO CUSTOM -->
    <div class="logo-container-custom">
        <div class="logo-box">
            <img src="{{ asset('images/tooth.svg') }}" alt="">
        </div>
        <div class="logo-text">
            <h5>Digital</h5>
            <span>Majda Bouzalmad</span>
            <small>Cabinet Dentaire</small>
        </div>
    </div>

    <!-- NAV LINKS -->
    <div class="nav flex-column">
        <a href="{{route('dashboard')}}" class=" @if (request()->routeIs('dashboard')) sidebar-link active @endif"><i class="bi bi-house-door me-3"></i><span
                class="hide-on-collapse">Accueil</span></a>
        <a href="{{route('indexPatients')}}" class="@if (request()->routeIs('indexPatients') || request()->routeIs('SoinDentaireIndex')|| request()->routeIs('seanceSoinIndex')) sidebar-link active @endif"><i class="bi bi-people me-3"></i><span class="hide-on-collapse">Patients</span></a>
        <a href="{{route('indexRDV')}}" class="@if (request()->routeIs('indexRDV')) sidebar-link active @endif"><i class="bi bi-calendar-event me-3"></i><span class="hide-on-collapse">Rendez-vous</span></a>
        <a href="{{route('indexFactures')}}" class="@if (request()->routeIs('indexFactures')) sidebar-link active @endif"><i class="bi bi-file-earmark-text me-3"></i><span class="hide-on-collapse">Factures</span></a>
        <a href="{{route('ordonnanceIndex')}}" class="@if (request()->routeIs('ordonnanceIndex')) sidebar-link active @endif"><i class="bi bi-prescription2 me-3"></i><span class="hide-on-collapse">Ordonnances</span></a>
    </div>
</nav>
