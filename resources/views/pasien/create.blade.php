@extends('layouts.app')

@section('title', 'Data Pasien Baru')

@section('content')

<div class="page-header">
  <h1>
    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
    Pendaftaran Pasien Baru
  </h1>
  <p>Tambahkan data pasien baru ke sistem</p>
</div>

<form action="{{ route('pasien.store') }}" method="POST" id="pasienForm">
@csrf

<div class="card">
  <div class="card-header">
    <div class="card-title">
      <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
      Data Pendaftaran Pasien
    </div>
  </div>
  <div class="card-body">

    {{-- Validation errors --}}
    @if ($errors->any())
      <div class="alert-error">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10" stroke-width="2"/><path d="M12 8v4m0 4h.01" stroke-linecap="round" stroke-width="2"/></svg>
        <div>
          <strong>Terdapat kesalahan input:</strong>
          <ul style="margin-top:4px;padding-left:16px">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    <div class="section-divider">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/></svg>
      Kartu Identitas
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">NIK <span class="required">*</span></label>
        <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
          placeholder="Masukkan NIK (16 digit)" maxlength="16"
          value="{{ old('nik') }}" required>
        @error('nik')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">No. Urut Pendaftaran</label>
        <input type="text" class="form-control" value="{{ str_pad($noUrut, 3, '0', STR_PAD_LEFT) }}" readonly
          style="background:#f0f0f0;font-weight:600;color:var(--pink-accent)">
        <small style="color:var(--text-light);font-size:11px">Otomatis per hari</small>
      </div>
    </div>

    <div class="section-divider" style="margin-top:8px">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
      Data Pribadi
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nama Lengkap <span class="required">*</span></label>
        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
          placeholder="Masukkan nama lengkap"
          value="{{ old('nama') }}" required>
        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Jenis Kelamin <span class="required">*</span></label>
        <div class="radio-group" style="padding:10px 0">
          <label class="radio-option">
            <input type="radio" name="jenis_kelamin" value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'checked' : '' }}>
            Laki-laki
          </label>
          <label class="radio-option">
            <input type="radio" name="jenis_kelamin" value="Perempuan" {{ old('jenis_kelamin', 'Perempuan') === 'Perempuan' ? 'checked' : '' }}>
            Perempuan
          </label>
        </div>
        @error('jenis_kelamin')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control"
          placeholder="Kota/Kabupaten" value="{{ old('tempat_lahir') }}">
      </div>
      <div class="form-group">
        <label class="form-label">Tanggal Lahir <span class="required">*</span></label>
        <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
          value="{{ old('tanggal_lahir') }}" required>
        @error('tanggal_lahir')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-full">
      <div class="form-group">
        <label class="form-label">Alamat Lengkap <span class="required">*</span></label>
        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
          rows="3" placeholder="Jl. Contoh No.1, RT/RW, Kelurahan, Kecamatan, Kota"
          required>{{ old('alamat') }}</textarea>
        @error('alamat')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nama Orang Tua Kandung</label>
        <input type="text" name="nama_ortu" class="form-control"
          placeholder="Nama ayah/ibu kandung" value="{{ old('nama_ortu') }}">
      </div>
      <div class="form-group">
        <label class="form-label">No. Telepon <span class="required">*</span></label>
        <input type="text" name="no_telp" class="form-control @error('no_telp') is-invalid @enderror"
          placeholder="Contoh: 081234567890" value="{{ old('no_telp') }}" required>
        @error('no_telp')<span class="invalid-feedback">{{ $message }}</span>@enderror
      </div>
    </div>

    <div class="form-actions">
      <a href="{{ route('pasien.index') }}" class="btn btn-gray">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali
      </a>
      <button type="submit" class="btn btn-green btn-loading-on-submit" id="submitPasienBtn">
        <span class="btn-text">
          <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          Simpan Data Pasien
        </span>
        <div class="spinner"></div>
      </button>
    </div>
  </div>
</div>

</form>

@endsection