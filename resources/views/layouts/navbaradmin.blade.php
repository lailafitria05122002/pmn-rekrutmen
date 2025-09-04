@php
  use Illuminate\Support\Facades\Auth;

  $user = Auth::user();
  $role = $user->role;

  $routePrefix = match($role) {
      'admin_hrga' => 'admin.hrga',
      'admin_she' => 'admin.she', 
      'admin_maintenance' => 'admin.maintenance',
      'admin_produksi' => 'admin.produksi',
      default => 'pelamar',
  };
@endphp

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0077B6;">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ route($routePrefix . '.dashboard') }}">
      <img src="{{ asset('logo full.png') }}" alt="Logo" style="width: 200px; height: auto;" class="me-2">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin"
      aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarAdmin">
      <ul class="navbar-nav ms-auto align-items-center">

        <li class="nav-item">
          <a href="{{ route($routePrefix . '.dashboard') }}"
             class="nav-link text-white {{ Route::is($routePrefix . '.dashboard') ? 'fw-bold' : '' }}">
             Dashboard
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route($routePrefix . '.tentang') }}"
             class="nav-link text-white {{ Route::is($routePrefix . '.tentang') ? 'fw-bold' : '' }}">
             Tentang Kami
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route($routePrefix . '.profil') }}"
             class="nav-link text-white {{ Route::is($routePrefix . '.profil') ? 'fw-bold' : '' }}">
             Profil
          </a>
        </li>

        @if($role === 'admin_hrga' || $role === 'admin_she' || $role === 'pelamar')
        <li class="nav-item">
          <a href="{{ route($routePrefix . '.lowongan.index') }}"
            class="nav-link text-white {{ Route::is($routePrefix . '.lowongan.*') ? 'fw-bold' : '' }}">
            Lowongan
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route($routePrefix . '.rekrutmen') }}"
            class="nav-link text-white {{ Route::is($routePrefix . '.rekrutmen*') || Route::is($routePrefix . '.tes*') || Route::is($routePrefix . '.nilai*') || Route::is($routePrefix . '.approval*') ? 'fw-bold' : '' }}">
            Rekrutmen
          </a>
        </li>
        @endif

        @if($role === 'admin_maintenance')
        <li class="nav-item">
          <a href="{{ route('admin.maintenance.tes.lapangan') }}"
            class="nav-link text-white {{ Route::is('admin.maintenance.tes.lapangan*') ? 'fw-bold' : '' }}">
            Tes Lapangan
          </a>
        </li>
        @endif

        @if($role === 'admin_produksi')
        <li class="nav-item">
          <a href="{{ route('admin.produksi.tes.pengalaman') }}"
            class="nav-link text-white {{ Route::is('admin.produksi.tes.pengalaman*') ? 'fw-bold' : '' }}">
            Tes Pengalaman
          </a>
        </li>
        @endif

        <li class="nav-item dropdown ms-3">
          <a class="nav-link dropdown-toggle p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ asset('profile-icon.png') }}" alt="Profil" width="35" height="35"
                 class="rounded-circle bg-white p-1">
          </a>
          <ul class="dropdown-menu dropdown-menu-end mt-2">
            <li class="dropdown-item-text text-center">
              <div class="fw-bold text-primary">{{ $user->name }}</div>
              <small class="text-muted">
                @switch($role)
                  @case('admin_hrga') Admin HRGA @break
                  @case('admin_she') Admin SHE @break  
                  @case('admin_maintenance') Admin Maintenance @break
                  @case('admin_produksi') Admin Produksi @break
                  @default Pelamar @break
                @endswitch
              </small>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item" href="{{ route($routePrefix . '.profil') }}">
                <i class="fas fa-user me-2"></i>Edit Profil
              </a>
            </li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">
                  <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
              </form>
            </li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>