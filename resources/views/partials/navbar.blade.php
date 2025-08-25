<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0077B6;">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="{{ asset('logo full.png') }}" alt="Logo" style="width: 200px; height: auto;" class="me-2">
        </a>

        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item">
                <a href="{{ url('/tentang') }}" class="nav-link text-white">Tentang Kami</a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/profil') }}" class="nav-link text-white {{ request()->is('profil') ? 'fw-bold' : '' }}">Profil</a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/lowongan') }}" class="nav-link text-white">Lowongan</a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/lamaran') }}" class="nav-link text-white">Lamaran</a>
            </li>

            <!-- Ikon Profil + Dropdown -->
            <li class="nav-item dropdown ms-3">
                <a class="nav-link p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset('profile-icon.png') }}" alt="Profil" width="35" height="35" class="rounded-circle bg-white p-1">
                </a>
                <ul class="dropdown-menu dropdown-menu-end mt-2">
                    <li>
                        <form method="POST" action="{{ url('/logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item fw-bold text-black">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

<!-- Script dropdown agar aktif -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
