@extends('layouts.app')
@section('title', 'Detail Pasien')
@section('content')

<div class="page-header">
  <h1><svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg> Detail Pasien</h1>
  <p>Informasi lengkap pasien</p>
</div>

<div class="card" style="margin-bottom:20px">
  <div class="card-header">
    <div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg> Identitas Pasien</div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <a href="{{ route('anamnesa.show', $pasien) }}" class="btn btn-green" style="font-size:13px"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg> Mulai Pemeriksaan</a>
      <a href="{{ route('pasien.edit', $pasien) }}" class="btn btn-pink" style="font-size:13px"><svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Edit</a>
    </div>
  </div>
  <div class="card-body">
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:16px">
      <div class="info-item"><span class="info-label">NIK</span><span class="info-value" style="font-family:monospace">{{ $pasien->nik }}</span></div>
      <div class="info-item"><span class="info-label">No. Urut</span><span class="info-value">{{ str_pad($pasien->no_urut, 3, '0', STR_PAD_LEFT) }}</span></div>
      <div class="info-item"><span class="info-label">Nama</span><span class="info-value">{{ $pasien->nama }}</span></div>
      <div class="info-item"><span class="info-label">Jenis Kelamin</span><span class="info-value">{{ $pasien->jenis_kelamin }}</span></div>
      <div class="info-item"><span class="info-label">TTL</span><span class="info-value">{{ $pasien->ttl }}</span></div>
      <div class="info-item"><span class="info-label">Umur</span><span class="info-value">{{ $pasien->umur }}</span></div>
      <div class="info-item" style="grid-column:1/-1"><span class="info-label">Alamat</span><span class="info-value">{{ $pasien->alamat }}</span></div>
      <div class="info-item"><span class="info-label">Nama Orang Tua</span><span class="info-value">{{ $pasien->nama_ortu ?: '-' }}</span></div>
      <div class="info-item"><span class="info-label">No. Telp</span><span class="info-value">{{ $pasien->no_telp }}</span></div>
    </div>
  </div>
</div>

{{-- RIWAYAT ANAMNESA --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-header"><div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg> Riwayat Anamnesa</div></div>
  <div class="card-body" style="padding:0;overflow-x:auto">
    <table class="data-table">
      <thead><tr><th>Tanggal</th><th>Poli</th><th>Petugas</th><th>Keluhan</th><th>Riwayat</th><th>Hamil</th></tr></thead>
      <tbody>
        @forelse($pasien->anamnesa->sortByDesc('created_at') as $a)
        <tr>
          <td style="font-size:12px;white-space:nowrap">{{ $a->created_at->format('d/m/Y H:i') }}</td>
          <td><span class="badge {{ $a->poli === 'KIA' ? 'badge-green' : ($a->poli === 'KB' ? 'badge-purple' : 'badge-orange') }}">{{ $a->poli ?? '-' }}</span></td>
          <td>{{ $a->nama_petugas }}</td>
          <td>{{ Str::limit($a->keluhan, 60) }}</td>
          <td>{{ Str::limit($a->riwayat_pasien ?: '-', 40) }}</td>
          <td><span class="badge {{ $a->status_hamil ? 'badge-pink' : 'badge-gray' }}">{{ $a->status_hamil ? 'Ya' : 'Tidak' }}</span></td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-light)">Belum ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- RIWAYAT PEMERIKSAAN FISIK --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-header"><div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg> Riwayat Pemeriksaan Fisik</div></div>
  <div class="card-body" style="padding:0;overflow-x:auto">
    <table class="data-table">
      <thead><tr><th>Tanggal</th><th>Kesadaran</th><th>TD</th><th>Nadi</th><th>Suhu</th><th>RR</th><th>TB</th><th>BB</th><th>LILA</th><th>LP</th><th>ANC</th></tr></thead>
      <tbody>
        @forelse($pasien->pemeriksaanFisik->sortByDesc('created_at') as $pf)
        <tr>
          <td style="font-size:12px;white-space:nowrap">{{ $pf->created_at->format('d/m/Y H:i') }}</td>
          <td>{{ $pf->kesadaran }}</td>
          <td>{{ $pf->tekanan_darah }}</td>
          <td>{{ $pf->nadi }}</td>
          <td>{{ $pf->suhu }}°C</td>
          <td>{{ $pf->nafas_rr }}</td>
          <td>{{ $pf->tinggi_badan }} cm</td>
          <td>{{ $pf->berat_badan }} kg</td>
          <td>{{ $pf->lingkar_lengan ? $pf->lingkar_lengan.' cm' : '-' }}</td>
          <td>{{ $pf->lingkar_perut ? $pf->lingkar_perut.' cm' : '-' }}</td>
          <td><span class="badge {{ $pf->anc_terpadu === 'Sudah' ? 'badge-green' : 'badge-gray' }}">{{ $pf->anc_terpadu }}</span></td>
        </tr>
        @empty
        <tr><td colspan="11" style="text-align:center;padding:20px;color:var(--text-light)">Belum ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- RIWAYAT DIAGNOSIS --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-header"><div class="card-title"><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg> Riwayat Diagnosis & Resep</div></div>
  <div class="card-body" style="padding:0;overflow-x:auto">
    <table class="data-table">
      <thead><tr><th>Tanggal</th><th>Diagnosa</th><th>Resep Obat</th><th>Edukasi</th><th>Pengingat KB</th></tr></thead>
      <tbody>
        @forelse($pasien->diagnosis->sortByDesc('created_at') as $d)
        <tr>
          <td style="font-size:12px;white-space:nowrap">{{ $d->created_at->format('d/m/Y H:i') }}</td>
          <td>{{ Str::limit($d->diagnosa, 60) }}</td>
          <td>{{ Str::limit($d->resep_obat ?: '-', 60) }}</td>
          <td>{{ Str::limit($d->edukasi ?: '-', 60) }}</td>
          <td>
            @if($d->tanggal_pengingat)
              <span class="badge badge-purple">{{ \Carbon\Carbon::parse($d->tanggal_pengingat)->format('d/m/Y') }}</span>
            @else
              -
            @endif
          </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:20px;color:var(--text-light)">Belum ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<a href="{{ route('pasien.index') }}" class="btn btn-gray" style="margin-bottom:24px">← Kembali ke Daftar</a>
@endsection
