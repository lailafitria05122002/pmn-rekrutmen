@php
  use Illuminate\Support\Facades\Auth;

  $user = Auth::user();
  $role = $user->role;

  // Tentukan prefix berdasarkan role
  $prefix = match($role) {
      'admin_hrga' => 'admin/hrga',
      'admin_she' => 'admin/she',
      'admin_maintenance' => 'admin/maintenance',
      'admin_produksi' => 'admin/produksi',
      default => 'dashboard',
  };
@endphp

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0077B6;">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="{{ url("$prefix/dashboard") }}">
      <img src="{{ asset('logo full.png') }}" alt="Logo" style="width: 200px; height: auto;" class="me-2">
    </a>

    <!-- Toggle Mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin"
      aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navbarAdmin">
      <ul class="navbar-nav ms-auto align-items-center">

        {{-- Menu Dashboard --}}
        <li class="nav-item">
          <a href="{{ url("$prefix/dashboard") }}"
             class="nav-link text-white {{ request()->is("$prefix/dashboard") ? 'fw-bold' : '' }}">Dashboard</a>
        </li>

        {{-- Menu Profil --}}
        <li class="nav-item">
          <a href="{{ url("$prefix/profil") }}"
             class="nav-link text-white {{ request()->is("$prefix/profil") ? 'fw-bold' : '' }}">Profil</a>
        </li>

        {{-- Hanya HRGA & SHE bisa akses lowongan --}}
        @if (in_array($role, ['admin_hrga', 'admin_she']))
          <li class="nav-item">
            <a href="{{ url("$prefix/lowongan") }}"
               class="nav-link text-white {{ request()->is("$prefix/lowongan*") ? 'fw-bold' : '' }}">Lowongan</a>
          </li>
        @endif

        {{-- Menu Rekrutmen (semua admin bisa akses) --}}
        <li class="nav-item">
          <a href="{{ url("$prefix/rekrutmen") }}"
             class="nav-link text-white {{ request()->is("$prefix/rekrutmen") ? 'fw-bold' : '' }}">Rekrutmen</a>
        </li>

        {{-- Tambahan menu opsional sesuai role, jika ada menu khusus di masa depan --}}
        {{-- @if ($role === 'admin_produksi')
          <li class="nav-item">
            <a href="#" class="nav-link text-white">Produksi Khusus</a>
          </li>
        @endif --}}

        {{-- Dropdown Profil & Logout --}}
        <li class="nav-item dropdown ms-3">
          <a class="nav-link dropdown-toggle p-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ asset('profile-icon.png') }}" alt="Profil" width="35" height="35"
                 class="rounded-circle bg-white p-1">
          </a>
          <ul class="dropdown-menu dropdown-menu-end mt-2">
            <li class="dropdown-item-text text-center fw-bold text-primary">{{ $user->name }}</li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger fw-bold">Logout</button>
              </form>
            </li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>
