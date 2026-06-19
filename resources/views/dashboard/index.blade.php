@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="page-header">
  <h1>
    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="3" y="3" width="7" height="7" rx="1" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1" stroke-width="2"/></svg>
    Dashboard
  </h1>
  <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong> — {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
</div>

{{-- STAT CARDS --}}
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon pink"><svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
    <div>
      <div class="stat-label">Total Pasien</div>
      <div class="stat-value">{{ $stats['total_pasien'] }}</div>
      <div class="stat-sub">↑ {{ $stats['pasien_baru_hari_ini'] }} baru hari ini</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green"><svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div>
    <div>
      <div class="stat-label">Poli KIA</div>
      <div class="stat-value">{{ $stats['poli_kia'] }}</div>
      <div class="stat-sub">Kesehatan Ibu & Anak</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon blue"><svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
    <div>
      <div class="stat-label">Poli KB</div>
      <div class="stat-value">{{ $stats['poli_kb'] }}</div>
      <div class="stat-sub">Keluarga Berencana</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon orange"><svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg></div>
    <div>
      <div class="stat-label">MTBS</div>
      <div class="stat-value">{{ $stats['poli_mtbs'] }}</div>
      <div class="stat-sub">Balita Sakit 0-6 th</div>
    </div>
  </div>
</div>

{{-- CONTENT ROW --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

  {{-- Pasien Terbaru --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg> Pasien Terbaru</div>
      <a href="{{ route('pasien.index') }}" style="font-size:12px;color:var(--pink-accent);font-weight:600">Lihat Semua →</a>
    </div>
    <div class="card-body" style="padding:0">
      @forelse($pasien_terbaru as $p)
        <div style="display:flex;align-items:center;gap:12px;padding:14px 20px;border-bottom:1px solid #E8EFFA">
          <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--pink-accent),#1856C2);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:13px;flex-shrink:0">
            {{ $p->inisial }}
          </div>
          <div style="flex:1;min-width:0">
            <div style="font-weight:600;font-size:13px;color:var(--text-dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $p->nama }}</div>
            <div style="font-size:11px;color:var(--text-light)">{{ $p->nik }} · {{ $p->umur }}</div>
          </div>
          <span class="badge {{ $p->poli === 'KIA' ? 'badge-green' : ($p->poli === 'KB' ? 'badge-purple' : 'badge-orange') }}">
            {{ $p->poli }}
          </span>
        </div>
      @empty
        <div class="no-data" style="padding:40px">
          <h3>Belum ada pasien</h3>
          <p>Tambahkan pasien baru untuk memulai</p>
        </div>
      @endforelse
    </div>
  </div>

  {{-- Aksi Cepat --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> Aksi Cepat</div>
    </div>
    <div class="card-body">
      <div style="display:flex;flex-direction:column;gap:12px">
        <a href="{{ route('pasien.create') }}" class="quick-action-link" style="background:var(--pink-secondary);border:1.5px solid var(--pink-primary)">
          <span style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:10px;background:var(--pink-accent);flex-shrink:0"><svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="white"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg></span>
          <div>
            <div style="font-weight:600;font-size:14px;color:var(--text-dark)">Daftarkan Pasien Baru</div>
            <div style="font-size:12px;color:var(--text-light)">Tambah data pasien ke sistem</div>
          </div>
        </a>
        <a href="{{ route('pelayanan.pilih-pasien') }}" class="quick-action-link" style="background:#F0FFF4;border:1.5px solid #C6F6D5">
          <span style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:10px;background:#48BB78;flex-shrink:0"><svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="white"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></span>
          <div>
            <div style="font-weight:600;font-size:14px;color:var(--text-dark)">Mulai Pemeriksaan</div>
            <div style="font-size:12px;color:var(--text-light)">Pilih pasien & mulai anamnese</div>
          </div>
        </a>
        <a href="{{ route('pemeriksaan.index') }}" class="quick-action-link" style="background:#EBF8FF;border:1.5px solid #BEE3F8">
          <span style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:10px;background:#4299E1;flex-shrink:0"><svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="white"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></span>
          <div>
            <div style="font-weight:600;font-size:14px;color:var(--text-dark)">Data Pemeriksaan</div>
            <div style="font-size:12px;color:var(--text-light)">{{ $stats['pemeriksaan_hari_ini'] }} pemeriksaan hari ini</div>
          </div>
        </a>

      </div>
    </div>
  </div>

</div>

{{-- PELAYANAN --}}
<div class="card" style="margin-top:20px">
  <div class="card-header">
    <div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg> Pelayanan Klinik</div>
  </div>
  <div class="card-body">
    <div class="pelayanan-grid">
      <a href="{{ route('pasien.index', ['poli' => 'KIA']) }}" class="pelayanan-card" style="text-decoration:none">
        <div class="pelayanan-icon"><svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg></div>
        <div class="pelayanan-title">Poli KIA</div>
        <div class="pelayanan-desc">Kesehatan Ibu & Anak</div>
      </a>
      <a href="{{ route('pasien.index', ['poli' => 'KB']) }}" class="pelayanan-card" style="text-decoration:none">
        <div class="pelayanan-icon"><svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
        <div class="pelayanan-title">Poli KB</div>
        <div class="pelayanan-desc">Keluarga Berencana</div>
      </a>
      <a href="{{ route('pasien.index', ['poli' => 'MTBS']) }}" class="pelayanan-card" style="text-decoration:none">
        <div class="pelayanan-icon"><svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg></div>
        <div class="pelayanan-title">MTBS</div>
        <div class="pelayanan-desc">Balita Sakit 0-6 tahun</div>
      </a>
    </div>
  </div>
</div>

@endsection

@push('styles')
<style>
.quick-action-link {
  display:flex;align-items:center;gap:14px;padding:16px;border-radius:12px;
  text-decoration:none;transition:all 0.2s;
}
.quick-action-link:hover { transform:translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
</style>
@endpush