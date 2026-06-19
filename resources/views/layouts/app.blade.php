<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') — PMB Sri Andayani, Amd.Keb</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@stack('styles')
</head>
<body>

<nav class="navbar">
  <div style="display:flex;align-items:center;gap:12px">
    <button id="menuToggleBtn" style="display:none;background:none;border:none;cursor:pointer;color:#4A5568;padding:4px">
      <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <div class="navbar-brand">
      <img src="{{ asset('assets/images/desain tanpa judul.png') }}" alt="Logo" style="height:44px;width:auto;display:block"/>
      <div>
        <div class="nav-title">PMB Sri Andayani</div>
        <div class="nav-subtitle">Amd.Keb</div>
      </div>
    </div>
  </div>
  <div class="navbar-right">
    <div class="notif-dropdown-wrapper">
      <button class="notif-btn" title="Notifikasi" id="notifBtn" onclick="toggleNotifPanel()">
        <div class="notif-badge" id="notifBadge" style="display:none"></div>
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
      </button>

      {{-- Notification Popup Panel --}}
      <div class="notif-panel" id="notifPanel">
        <div class="notif-panel-header">
          <h4>Notifikasi</h4>
          <a href="{{ route('notifications.index') }}" class="notif-panel-link">Lihat Semua</a>
        </div>
        <div class="notif-panel-body" id="notifPanelBody">
          <div class="notif-panel-loading">
            <div class="notif-spinner"></div>
            <span>Memuat notifikasi...</span>
          </div>
        </div>
        <div class="notif-panel-footer">
          <span id="notifPanelCount">0 notifikasi</span>
        </div>
      </div>
    </div>
    <div class="user-dropdown">
      <button class="user-avatar" id="avatarBtn">
        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
      </button>
      <div class="dropdown-menu" id="dropdownMenu">
        <div class="dropdown-header">
          <div class="d-name">{{ auth()->user()->name }}</div>
          <div class="d-role">{{ ucfirst(auth()->user()->role ?? 'Bidan') }}</div>
        </div>
        <a href="{{ route('profile.show') }}" class="dropdown-item">
          <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
          Profil Saya
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="dropdown-item danger">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            Keluar
          </button>
        </form>
      </div>
    </div>
  </div>
</nav>

<div id="sidebarOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:49"></div>

<div class="app-body">
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-section">
      <div class="sidebar-section-title">Menu Utama</div>
      <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="3" y="3" width="7" height="7" rx="1" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1" stroke-width="2"/></svg>
        Dashboard
      </a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-section-title">Pendaftaran</div>
      <a href="{{ route('pasien.create') }}" class="nav-item {{ request()->routeIs('pasien.create') ? 'active' : '' }}">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
        Pasien Baru
        <span class="nav-badge">+</span>
      </a>
      <a href="{{ route('pasien.index') }}" class="nav-item {{ request()->routeIs('pasien.index','pasien.show','pasien.edit') ? 'active' : '' }}">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        Pasien Terdaftar
      </a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-section-title">Pelayanan</div>
      <button class="nav-item {{ request()->routeIs('anamnesa.*','pelayanan.*') ? 'active' : '' }}" onclick="toggleAnamnesa(this)" type="button">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Anamnese
        <svg id="anamnesa-arrow" class="chevron" style="margin-left:auto" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </button>
      <div class="nav-submenu {{ request()->routeIs('anamnesa.*','pelayanan.*') ? 'open' : '' }}" id="anamnesa-menu">
        <a href="{{ route('pelayanan.pilih-pasien') }}" class="nav-subitem {{ request()->routeIs('pelayanan.pilih-pasien') ? 'active' : '' }}"><svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/></svg>Pilih Pasien</a>
      </div>
      <a href="{{ route('pemeriksaan.index') }}" class="nav-item {{ request()->routeIs('pemeriksaan.*') ? 'active' : '' }}">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        Data Pemeriksaan
      </a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-section-title">Edukasi</div>
      <a href="{{ route('dashboard.artikel.index') }}" class="nav-item {{ request()->routeIs('dashboard.artikel.*') ? 'active' : '' }}">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
        Artikel
      </a>
      <a href="{{ route('dashboard.faq.index') }}" class="nav-item {{ request()->routeIs('dashboard.faq.*') ? 'active' : '' }}">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Tanya Jawab
        @php $pendingFaqCount = \App\Models\Faq::pending()->count(); @endphp
        @if($pendingFaqCount > 0)
          <span class="nav-badge">{{ $pendingFaqCount }}</span>
        @endif
      </a>
    </div>
    <div class="sidebar-section" style="margin-top:16px">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="nav-item" style="color:#E53E3E">
          <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
          Keluar
        </button>
      </form>
    </div>
  </aside>

  <main class="main-content">
    @yield('content')

    <footer class="app-footer">
      <p>&copy; {{ date('Y') }} PMB Sri Andayani, Amd.Keb — Sistem Informasi Klinik Bidan</p>
    </footer>
  </main>
</div>

{{-- Floating Action Button - Halaman Edukasi --}}
<a href="{{ route('klinik.home') }}" class="fab-edukasi" id="fabEdukasi" title="Halaman Edukasi" target="_blank">
  <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
  </svg>
  <span class="fab-tooltip">Halaman Edukasi</span>
</a>

<style>
.fab-edukasi {
  position: fixed;
  bottom: 28px;
  right: 28px;
  width: 56px;
  height: 56px;
  border-radius: 16px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.45), 0 2px 8px rgba(0,0,0,0.1);
  cursor: pointer;
  text-decoration: none;
  z-index: 999;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  animation: fab-appear 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
  transform: scale(0);
}

@keyframes fab-appear {
  0% { transform: scale(0) rotate(-180deg); }
  100% { transform: scale(1) rotate(0deg); }
}

.fab-edukasi:hover {
  transform: scale(1.1) translateY(-3px);
  box-shadow: 0 10px 30px rgba(102, 126, 234, 0.55), 0 4px 12px rgba(0,0,0,0.15);
  background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

.fab-edukasi:active {
  transform: scale(0.95);
}

.fab-edukasi svg {
  transition: transform 0.3s ease;
}

.fab-edukasi:hover svg {
  transform: scale(1.15);
}

.fab-tooltip {
  position: absolute;
  right: 68px;
  background: #1a202c;
  color: white;
  padding: 8px 14px;
  border-radius: 8px;
  font-size: 12px;
  font-weight: 600;
  white-space: nowrap;
  opacity: 0;
  pointer-events: none;
  transition: all 0.25s ease;
  transform: translateX(8px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.fab-tooltip::after {
  content: '';
  position: absolute;
  right: -6px;
  top: 50%;
  transform: translateY(-50%);
  border-width: 6px 0 6px 6px;
  border-style: solid;
  border-color: transparent transparent transparent #1a202c;
}

.fab-edukasi:hover .fab-tooltip {
  opacity: 1;
  transform: translateX(0);
}

@media (max-width: 768px) {
  .fab-edukasi {
    bottom: 20px;
    right: 20px;
    width: 50px;
    height: 50px;
    border-radius: 14px;
  }
  .fab-tooltip {
    display: none;
  }
}
</style>

<div class="toast-container" id="toastContainer"></div>
@if(session('success'))
  <span id="sessionToast" data-message="{{ session('success') }}" data-type="success" style="display:none"></span>
@elseif(session('error'))
  <span id="sessionToast" data-message="{{ session('error') }}" data-type="error" style="display:none"></span>
@endif

<style>
@media (max-width: 768px) {
  #menuToggleBtn { display: block !important; }
  #sidebarOverlay.show { display: block !important; }
}
</style>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>