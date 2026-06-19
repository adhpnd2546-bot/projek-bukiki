@extends('layouts.app')
@section('title', 'Anamnesa - Step 1')
@section('content')

<div class="page-header">
  <h1><svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Anamnesa — {{ $pasien->nama }}</h1>
  <p>Langkah 1 dari 3: Data anamnesa pasien</p>
</div>

<div class="stepper">
  <div class="step-item"><div class="step-circle active">1</div><span class="step-label active">Anamnesa</span></div>
  <div class="step-line"></div>
  <div class="step-item"><div class="step-circle">2</div><span class="step-label">Pemeriksaan Fisik</span></div>
  <div class="step-line"></div>
  <div class="step-item"><div class="step-circle">3</div><span class="step-label">Diagnosis</span></div>
</div>

<form action="{{ route('anamnesa.step1.store', $pasien) }}" method="POST">
@csrf
<div class="card">
  <div class="card-header"><div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg> Data Anamnesa</div></div>
  <div class="card-body">

    @if ($errors->any())
      <div class="alert-error">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10" stroke-width="2"/><path d="M12 8v4m0 4h.01" stroke-linecap="round" stroke-width="2"/></svg>
        <div><strong>Kesalahan:</strong>
          <ul style="margin-top:4px;padding-left:16px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      </div>
    @endif

    <div class="section-divider"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Petugas Pemeriksa</div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nama Petugas <span class="required">*</span></label>
        <input type="text" name="nama_petugas" class="form-control @error('nama_petugas') is-invalid @enderror"
          placeholder="Nama bidan/petugas pemeriksa"
          value="{{ old('nama_petugas', $anamnesa->nama_petugas ?? auth()->user()->name) }}" required>
        @error('nama_petugas')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="section-divider" style="margin-top:8px"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg> Keluhan & Riwayat</div>

    <div class="form-full">
      <div class="form-group">
        <label class="form-label">Keluhan <span class="required">*</span></label>
        <textarea name="keluhan" class="form-control @error('keluhan') is-invalid @enderror" rows="3" required
          placeholder="Deskripsikan keluhan pasien">{{ old('keluhan', $anamnesa->keluhan ?? '') }}</textarea>
        @error('keluhan')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-full">
      <div class="form-group">
        <label class="form-label">Status Riwayat Pasien</label>
        <textarea name="riwayat_pasien" class="form-control" rows="2"
          placeholder="Riwayat penyakit yang pernah diderita">{{ old('riwayat_pasien', $anamnesa->riwayat_pasien ?? '') }}</textarea>
      </div>
    </div>

    <div class="section-divider" style="margin-top:8px"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg> Status Kehamilan</div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Apakah pasien sedang hamil? <span class="required">*</span></label>
        <div class="radio-group" style="padding:10px 0">
          <label class="radio-option">
            <input type="radio" name="status_hamil" value="1" {{ old('status_hamil', $anamnesa->status_hamil ?? 0) == 1 ? 'checked' : '' }}>
            Ya, sedang hamil
          </label>
          <label class="radio-option">
            <input type="radio" name="status_hamil" value="0" {{ old('status_hamil', $anamnesa->status_hamil ?? 0) == 0 ? 'checked' : '' }}>
            Tidak
          </label>
        </div>
      </div>
    </div>

    <div class="form-actions">
      <a href="{{ route('pasien.show', $pasien) }}" class="btn btn-gray">← Kembali</a>
      <button type="submit" class="btn btn-green btn-loading-on-submit">
        <span class="btn-text">Simpan & Lanjut →</span>
        <div class="spinner"></div>
      </button>
    </div>
  </div>
</div>
</form>
@endsection
