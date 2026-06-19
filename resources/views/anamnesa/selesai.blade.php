@extends('layouts.app')
@section('title', 'Pemeriksaan Selesai')
@section('content')

<div class="page-header">
  <h1><svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Pemeriksaan Selesai</h1>
  <p>Ringkasan data pemeriksaan pasien {{ $pasien->nama }}</p>
</div>

<div class="stepper">
  <div class="step-item"><div class="step-circle done"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div><span class="step-label done">Anamnesa</span></div>
  <div class="step-line done"></div>
  <div class="step-item"><div class="step-circle done"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div><span class="step-label done">Pemeriksaan Fisik</span></div>
  <div class="step-line done"></div>
  <div class="step-item"><div class="step-circle done"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div><span class="step-label done">Diagnosis</span></div>
</div>

{{-- ANAMNESA SUMMARY --}}
<div class="card" style="margin-bottom:16px">
  <div class="card-header"><div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg> Anamnesa</div></div>
  <div class="card-body">
    @if($pasien->latestAnamnesa)
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
      <div class="info-item"><span class="info-label">Petugas</span><span class="info-value">{{ $pasien->latestAnamnesa->nama_petugas }}</span></div>
      <div class="info-item"><span class="info-label">Status Hamil</span><span class="info-value"><span class="badge {{ $pasien->latestAnamnesa->status_hamil ? 'badge-pink' : 'badge-gray' }}">{{ $pasien->latestAnamnesa->status_hamil ? 'Ya' : 'Tidak' }}</span></span></div>
      <div class="info-item" style="grid-column:1/-1"><span class="info-label">Keluhan</span><span class="info-value">{{ $pasien->latestAnamnesa->keluhan }}</span></div>
      <div class="info-item" style="grid-column:1/-1"><span class="info-label">Riwayat Pasien</span><span class="info-value">{{ $pasien->latestAnamnesa->riwayat_pasien ?: '-' }}</span></div>
    </div>
    @else
    <p style="color:var(--text-light)">Data belum tersedia</p>
    @endif
  </div>
</div>

{{-- PEMERIKSAAN FISIK SUMMARY --}}
<div class="card" style="margin-bottom:16px">
  <div class="card-header"><div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2"/></svg> Pemeriksaan Fisik</div></div>
  <div class="card-body">
    @if($pf = $pasien->latestPemeriksaanFisik)
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px">
      <div class="info-item"><span class="info-label">Kesadaran</span><span class="info-value">{{ $pf->kesadaran }}</span></div>
      <div class="info-item"><span class="info-label">Tekanan Darah</span><span class="info-value">{{ $pf->tekanan_darah }}</span></div>
      <div class="info-item"><span class="info-label">Nadi</span><span class="info-value">{{ $pf->nadi }} /mnt</span></div>
      <div class="info-item"><span class="info-label">Suhu</span><span class="info-value">{{ $pf->suhu }} °C</span></div>
      <div class="info-item"><span class="info-label">Nafas (RR)</span><span class="info-value">{{ $pf->nafas_rr }} /mnt</span></div>
      <div class="info-item"><span class="info-label">Tinggi Badan</span><span class="info-value">{{ $pf->tinggi_badan }} cm</span></div>
      <div class="info-item"><span class="info-label">Berat Badan</span><span class="info-value">{{ $pf->berat_badan }} kg</span></div>
      <div class="info-item"><span class="info-label">Lingkar Lengan</span><span class="info-value">{{ $pf->lingkar_lengan ? $pf->lingkar_lengan.' cm' : '-' }}</span></div>
      <div class="info-item"><span class="info-label">Lingkar Perut</span><span class="info-value">{{ $pf->lingkar_perut ? $pf->lingkar_perut.' cm' : '-' }}</span></div>
      <div class="info-item"><span class="info-label">ANC Terpadu</span><span class="info-value"><span class="badge {{ $pf->anc_terpadu === 'Sudah' ? 'badge-green' : 'badge-gray' }}">{{ $pf->anc_terpadu }}</span></span></div>
    </div>
    @else
    <p style="color:var(--text-light)">Data belum tersedia</p>
    @endif
  </div>
</div>

{{-- DIAGNOSIS SUMMARY --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-header"><div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg> Diagnosis & Resep</div></div>
  <div class="card-body">
    @if($dx = $pasien->latestDiagnosis)
    <div style="display:grid;grid-template-columns:1fr;gap:12px">
      <div class="info-item"><span class="info-label">Diagnosa</span><span class="info-value">{{ $dx->diagnosa }}</span></div>
      <div class="info-item"><span class="info-label">Resep Obat</span><span class="info-value">{{ $dx->resep_obat ?: '-' }}</span></div>
      <div class="info-item"><span class="info-label">Edukasi</span><span class="info-value">{{ $dx->edukasi ?: '-' }}</span></div>
      @if($dx->tanggal_pengingat)
      <div class="info-item"><span class="info-label">Tanggal Pengingat KB</span><span class="info-value">{{ \Carbon\Carbon::parse($dx->tanggal_pengingat)->translatedFormat('d F Y') }}</span></div>
      @endif
    </div>
    @else
    <p style="color:var(--text-light)">Data belum tersedia</p>
    @endif
  </div>
</div>

<div style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap">
  <a href="{{ route('pasien.show', $pasien) }}" class="btn btn-pink"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg> Lihat Detail Pasien</a>
  <a href="{{ route('pasien.index') }}" class="btn btn-gray">← Kembali ke Daftar</a>
</div>

@endsection
