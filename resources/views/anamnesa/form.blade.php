@extends('layouts.app')
@section('title', 'Pelayanan — ' . $pasien->nama)
@section('content')

<div class="page-header">
  <h1><svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg> Pelayanan — {{ $pasien->nama }}</h1>
  <p>Form pemeriksaan lengkap: anamnesa, pemeriksaan fisik, dan diagnosis</p>
</div>

{{-- Patient Info Card --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-body" style="padding:16px 20px">
    <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
      <div class="avatar-sm" style="width:48px;height:48px;font-size:16px">{{ $pasien->inisial }}</div>
      <div>
        <div style="font-weight:600;font-size:16px;color:var(--text-dark)">{{ $pasien->nama }}</div>
        <div style="font-size:12px;color:var(--text-light)">{{ $pasien->ttl }} &middot; Umur {{ $pasien->umur }} &middot; {{ $pasien->jenis_kelamin }}</div>
      </div>
      <div style="margin-left:auto">
        <span class="badge badge-green">NIK: {{ $pasien->nik }}</span>
      </div>
    </div>
  </div>
</div>

<form action="{{ route('anamnesa.store', $pasien) }}" method="POST">
@csrf

{{-- SECTION 1: Anamnesa + Poli --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-header">
    <div class="card-title">
      <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
      1. Anamnesa & Poli Tujuan
    </div>
  </div>
  <div class="card-body">

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Poli Tujuan <span class="required">*</span></label>
        <select name="poli" class="form-control @error('poli') is-invalid @enderror" required>
          <option value="">-- Pilih Poli --</option>
          <option value="KIA" {{ old('poli', $anamnesa->poli ?? '') === 'KIA' ? 'selected' : '' }}>KIA (Kesehatan Ibu & Anak)</option>
          <option value="KB" {{ old('poli', $anamnesa->poli ?? '') === 'KB' ? 'selected' : '' }}>KB (Keluarga Berencana)</option>
          <option value="MTBS" {{ old('poli', $anamnesa->poli ?? '') === 'MTBS' ? 'selected' : '' }}>MTBS (Balita Sakit 0-6 th)</option>
        </select>
        @error('poli')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Nama Petugas <span class="required">*</span></label>
        <input type="text" name="nama_petugas" class="form-control @error('nama_petugas') is-invalid @enderror"
          placeholder="Nama bidan/petugas pemeriksa"
          value="{{ old('nama_petugas', $anamnesa->nama_petugas ?? auth()->user()->name) }}" required>
        @error('nama_petugas')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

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

  </div>
</div>

{{-- SECTION 2: Pemeriksaan Fisik --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-header">
    <div class="card-title">
      <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
      2. Pemeriksaan Fisik
    </div>
  </div>
  <div class="card-body">

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Kesadaran <span class="required">*</span></label>
        <select name="kesadaran" class="form-control" required>
          @foreach(['Komposmentis','Somnolen','Sopor','Koma'] as $k)
            <option value="{{ $k }}" {{ old('kesadaran', $pemeriksaan->kesadaran ?? 'Komposmentis') === $k ? 'selected' : '' }}>{{ $k }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="section-divider"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg> Tanda Vital</div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">TD Sistolik (mmHg) <span class="required">*</span></label>
        <input type="number" name="td_sistolik" class="form-control @error('td_sistolik') is-invalid @enderror"
          placeholder="120" min="50" max="300" value="{{ old('td_sistolik', $pemeriksaan->td_sistolik ?? '') }}" required>
        @error('td_sistolik')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">TD Diastolik (mmHg) <span class="required">*</span></label>
        <input type="number" name="td_diastolik" class="form-control @error('td_diastolik') is-invalid @enderror"
          placeholder="80" min="30" max="200" value="{{ old('td_diastolik', $pemeriksaan->td_diastolik ?? '') }}" required>
        @error('td_diastolik')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nadi (N) per menit <span class="required">*</span></label>
        <input type="number" name="nadi" class="form-control @error('nadi') is-invalid @enderror"
          placeholder="80" min="30" max="250" value="{{ old('nadi', $pemeriksaan->nadi ?? '') }}" required>
        @error('nadi')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Suhu (S) °C <span class="required">*</span></label>
        <input type="number" step="0.1" name="suhu" class="form-control @error('suhu') is-invalid @enderror"
          placeholder="36.5" min="30" max="45" value="{{ old('suhu', $pemeriksaan->suhu ?? '') }}" required>
        @error('suhu')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nafas (RR) per menit <span class="required">*</span></label>
        <input type="number" name="nafas_rr" class="form-control @error('nafas_rr') is-invalid @enderror"
          placeholder="20" min="5" max="60" value="{{ old('nafas_rr', $pemeriksaan->nafas_rr ?? '') }}" required>
        @error('nafas_rr')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="section-divider"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg> Antropometri</div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Tinggi Badan (TB) cm <span class="required">*</span></label>
        <input type="number" step="0.1" name="tinggi_badan" class="form-control @error('tinggi_badan') is-invalid @enderror"
          placeholder="160" value="{{ old('tinggi_badan', $pemeriksaan->tinggi_badan ?? '') }}" required>
        @error('tinggi_badan')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Berat Badan (BB) kg <span class="required">*</span></label>
        <input type="number" step="0.1" name="berat_badan" class="form-control @error('berat_badan') is-invalid @enderror"
          placeholder="55" value="{{ old('berat_badan', $pemeriksaan->berat_badan ?? '') }}" required>
        @error('berat_badan')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Lingkar Lengan (LILA) cm</label>
        <input type="number" step="0.1" name="lingkar_lengan" class="form-control"
          placeholder="25" value="{{ old('lingkar_lengan', $pemeriksaan->lingkar_lengan ?? '') }}">
      </div>
      <div class="form-group">
        <label class="form-label">Lingkar Perut cm</label>
        <input type="number" step="0.1" name="lingkar_perut" class="form-control"
          placeholder="80" value="{{ old('lingkar_perut', $pemeriksaan->lingkar_perut ?? '') }}">
      </div>
    </div>

    <div class="section-divider"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg> ANC Terpadu</div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">ANC Terpadu <span class="required">*</span></label>
        <div class="radio-group" style="padding:10px 0">
          <label class="radio-option">
            <input type="radio" name="anc_terpadu" value="Belum" {{ old('anc_terpadu', $pemeriksaan->anc_terpadu ?? 'Belum') === 'Belum' ? 'checked' : '' }}>
            Belum
          </label>
          <label class="radio-option">
            <input type="radio" name="anc_terpadu" value="Sudah" {{ old('anc_terpadu', $pemeriksaan->anc_terpadu ?? '') === 'Sudah' ? 'checked' : '' }}>
            Sudah
          </label>
        </div>
      </div>
    </div>

  </div>
</div>

{{-- SECTION 3: Diagnosis --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-header">
    <div class="card-title">
      <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
      3. Diagnosis & Resep
    </div>
  </div>
  <div class="card-body">

    <div class="form-full">
      <div class="form-group">
        <label class="form-label">Diagnosa <span class="required">*</span></label>
        <textarea name="diagnosa" class="form-control @error('diagnosa') is-invalid @enderror" rows="3" required
          placeholder="Tuliskan diagnosa penyakit pasien">{{ old('diagnosa', $diagnosis->diagnosa ?? '') }}</textarea>
        @error('diagnosa')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-full">
      <div class="form-group">
        <label class="form-label">Resep Obat</label>
        <textarea name="resep_obat" class="form-control" rows="3"
          placeholder="Tuliskan resep obat yang diberikan">{{ old('resep_obat', $diagnosis->resep_obat ?? '') }}</textarea>
      </div>
    </div>

    <div class="form-full">
      <div class="form-group">
        <label class="form-label">Edukasi Pasien</label>
        <textarea name="edukasi" class="form-control" rows="3"
          placeholder="Tuliskan edukasi/saran untuk pasien">{{ old('edukasi', $diagnosis->edukasi ?? '') }}</textarea>
      </div>
    </div>

    <!-- Tambah Input Tanggal Pengingat (Hanya untuk KB) -->
    <div class="form-full" id="tanggalPengingatContainer" style="margin-top:12px; display:none;">
      <div class="form-group">
        <label class="form-label">Tanggal Pengingat / Kontrol KB Kembali</label>
        <input type="date" name="tanggal_pengingat" class="form-control @error('tanggal_pengingat') is-invalid @enderror"
          value="{{ old('tanggal_pengingat', $diagnosis->tanggal_pengingat ?? '') }}">
        @error('tanggal_pengingat')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-actions">
      <a href="{{ route('pelayanan.pilih-pasien') }}" class="btn btn-gray">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali
      </a>
      <button type="submit" class="btn btn-green btn-loading-on-submit">
        <span class="btn-text">
          <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          Simpan Semua Data
        </span>
        <div class="spinner"></div>
      </button>
    </div>

  </div>
</div>

</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const poliSelect = document.querySelector('select[name="poli"]');
    const reminderContainer = document.getElementById('tanggalPengingatContainer');
    const reminderInput = document.querySelector('input[name="tanggal_pengingat"]');

    function toggleReminder() {
        if (poliSelect && poliSelect.value === 'KB') {
            reminderContainer.style.display = 'block';
        } else {
            reminderContainer.style.display = 'none';
            if (reminderInput) {
                reminderInput.value = '';
            }
        }
    }

    if (poliSelect) {
        poliSelect.addEventListener('change', toggleReminder);
        toggleReminder(); // Jalankan cek awal saat halaman dimuat
    }
});
</script>

@endsection
