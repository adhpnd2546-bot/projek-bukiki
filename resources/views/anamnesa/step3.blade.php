@extends('layouts.app')
@section('title', 'Diagnosis - Step 3')
@section('content')

<div class="page-header">
  <h1><svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg> Diagnosis — {{ $pasien->nama }}</h1>
  <p>Langkah 3 dari 3: Diagnosis, resep obat & edukasi</p>
</div>

<div class="stepper">
  <div class="step-item"><div class="step-circle done"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div><span class="step-label done">Anamnesa</span></div>
  <div class="step-line done"></div>
  <div class="step-item"><div class="step-circle done"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div><span class="step-label done">Pemeriksaan Fisik</span></div>
  <div class="step-line done"></div>
  <div class="step-item"><div class="step-circle active">3</div><span class="step-label active">Diagnosis</span></div>
</div>

<form action="{{ route('anamnesa.step3.store', $pasien) }}" method="POST">
@csrf
<div class="card">
  <div class="card-header"><div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg> Diagnosis & Resep</div></div>
  <div class="card-body">

    @if ($errors->any())
      <div class="alert-error">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10" stroke-width="2"/><path d="M12 8v4m0 4h.01" stroke-linecap="round" stroke-width="2"/></svg>
        <div><strong>Kesalahan:</strong>
          <ul style="margin-top:4px;padding-left:16px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      </div>
    @endif

    <div class="section-divider"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg> Diagnosa Sakit</div>

    <div class="form-full">
      <div class="form-group">
        <label class="form-label">Diagnosa <span class="required">*</span></label>
        <textarea name="diagnosa" class="form-control @error('diagnosa') is-invalid @enderror" rows="3" required
          placeholder="Tuliskan diagnosa penyakit pasien">{{ old('diagnosa', $diagnosis->diagnosa ?? '') }}</textarea>
        @error('diagnosa')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="section-divider" style="margin-top:8px"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg> Resep Obat</div>

    <div class="form-full">
      <div class="form-group">
        <label class="form-label">Resep Obat</label>
        <textarea name="resep_obat" class="form-control" rows="3"
          placeholder="Tuliskan resep obat yang diberikan">{{ old('resep_obat', $diagnosis->resep_obat ?? '') }}</textarea>
      </div>
    </div>

    <div class="section-divider" style="margin-top:8px"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg> Edukasi Pasien</div>

    <div class="form-full">
      <div class="form-group">
        <label class="form-label">Edukasi</label>
        <textarea name="edukasi" class="form-control" rows="3"
          placeholder="Tuliskan edukasi/saran untuk pasien">{{ old('edukasi', $diagnosis->edukasi ?? '') }}</textarea>
      </div>
    </div>

    @if(($pasien->latestAnamnesa->poli ?? '') === 'KB')
    <!-- Tambah Input Tanggal Pengingat (Hanya untuk KB) -->
    <div class="form-full" style="margin-top:12px">
      <div class="form-group">
        <label class="form-label">Tanggal Pengingat / Kontrol KB Kembali</label>
        <input type="date" name="tanggal_pengingat" class="form-control @error('tanggal_pengingat') is-invalid @enderror"
          value="{{ old('tanggal_pengingat', $diagnosis->tanggal_pengingat ?? '') }}">
        @error('tanggal_pengingat')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>
    @endif

    <div class="form-actions">
      <a href="{{ route('anamnesa.step2', $pasien) }}" class="btn btn-gray">← Kembali</a>
      <button type="submit" class="btn btn-green btn-loading-on-submit">
        <span class="btn-text">
          <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          Simpan & Selesai
        </span>
        <div class="spinner"></div>
      </button>
    </div>
  </div>
</div>
</form>
@endsection
