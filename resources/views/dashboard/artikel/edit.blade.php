@extends('layouts.app')

@section('title', 'Edit Artikel')

@section('content')

<div class="page-header">
  <h1>
    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
    Edit Artikel
  </h1>
  <p>Perbarui artikel edukasi kesehatan</p>
</div>

<div style="max-width:800px">
  <div class="card">
    <div class="card-header">
      <div class="card-title">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        Form Edit Artikel
      </div>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('dashboard.artikel.update', $article) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom:20px">
          <label for="judul" style="display:block;font-size:13px;font-weight:600;color:var(--text-dark);margin-bottom:8px">Judul Artikel</label>
          <input type="text" id="judul" name="judul" value="{{ old('judul', $article->judul) }}"
                 style="width:100%;padding:12px 14px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:14px;font-family:'Plus Jakarta Sans',sans-serif;outline:none;box-sizing:border-box;transition:border-color 0.2s;background:white;color:#2D3748"
                 onfocus="this.style.borderColor='#1856C2'" onblur="this.style.borderColor='#E2E8F0'"
                 placeholder="Masukkan judul artikel" required>
          @error('judul') <div style="color:#E53E3E;font-size:12px;margin-top:6px">{{ $message }}</div> @enderror
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
          <div>
            <label for="kategori" style="display:block;font-size:13px;font-weight:600;color:var(--text-dark);margin-bottom:8px">Kategori</label>
            <select id="kategori" name="kategori" required
                    style="width:100%;padding:12px 14px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:14px;font-family:'Plus Jakarta Sans',sans-serif;outline:none;box-sizing:border-box;transition:border-color 0.2s;background:white;color:#2D3748"
                    onfocus="this.style.borderColor='#1856C2'" onblur="this.style.borderColor='#E2E8F0'">
              <option value="Edukasi" {{ old('kategori', $article->kategori) === 'Edukasi' ? 'selected' : '' }}>Edukasi</option>
              <option value="Penelitian" {{ old('kategori', $article->kategori) === 'Penelitian' ? 'selected' : '' }}>Penelitian</option>
              <option value="Buku Ajar" {{ old('kategori', $article->kategori) === 'Buku Ajar' ? 'selected' : '' }}>Buku Ajar</option>
              <option value="Pelayanan" {{ old('kategori', $article->kategori) === 'Pelayanan' ? 'selected' : '' }}>Pelayanan</option>
              <option value="Info Sehat" {{ old('kategori', $article->kategori) === 'Info Sehat' ? 'selected' : '' }}>Info Sehat</option>
            </select>
            @error('kategori') <div style="color:#E53E3E;font-size:12px;margin-top:6px">{{ $message }}</div> @enderror
          </div>
          <div>
            <label for="status" style="display:block;font-size:13px;font-weight:600;color:var(--text-dark);margin-bottom:8px">Status</label>
            <select id="status" name="status" required
                    style="width:100%;padding:12px 14px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:14px;font-family:'Plus Jakarta Sans',sans-serif;outline:none;box-sizing:border-box;transition:border-color 0.2s;background:white;color:#2D3748"
                    onfocus="this.style.borderColor='#1856C2'" onblur="this.style.borderColor='#E2E8F0'">
              <option value="draft" {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>Draft</option>
              <option value="publish" {{ old('status', $article->status) === 'publish' ? 'selected' : '' }}>Publikasikan</option>
            </select>
            @error('status') <div style="color:#E53E3E;font-size:12px;margin-top:6px">{{ $message }}</div> @enderror
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
          <div>
            <label for="penulis" style="display:block;font-size:13px;font-weight:600;color:var(--text-dark);margin-bottom:8px">Penulis</label>
            <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $article->penulis) }}"
                   style="width:100%;padding:12px 14px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:14px;font-family:'Plus Jakarta Sans',sans-serif;outline:none;box-sizing:border-box;transition:border-color 0.2s;background:white;color:#2D3748"
                   onfocus="this.style.borderColor='#1856C2'" onblur="this.style.borderColor='#E2E8F0'"
                   placeholder="Nama penulis">
            @error('penulis') <div style="color:#E53E3E;font-size:12px;margin-top:6px">{{ $message }}</div> @enderror
          </div>
          <div>
            <label for="sumber" style="display:block;font-size:13px;font-weight:600;color:var(--text-dark);margin-bottom:8px">Sumber / Link</label>
            <input type="text" id="sumber" name="sumber" value="{{ old('sumber', $article->sumber) }}"
                   style="width:100%;padding:12px 14px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:14px;font-family:'Plus Jakarta Sans',sans-serif;outline:none;box-sizing:border-box;transition:border-color 0.2s;background:white;color:#2D3748"
                   onfocus="this.style.borderColor='#1856C2'" onblur="this.style.borderColor='#E2E8F0'"
                   placeholder="Nama jurnal / sumber artikel">
            @error('sumber') <div style="color:#E53E3E;font-size:12px;margin-top:6px">{{ $message }}</div> @enderror
          </div>
        </div>

        <div style="margin-bottom:20px">
          <label for="konten" style="display:block;font-size:13px;font-weight:600;color:var(--text-dark);margin-bottom:8px">Konten Artikel</label>
          <textarea id="konten" name="konten" rows="12" required
                    style="width:100%;padding:14px 16px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:14px;line-height:1.6;font-family:'Plus Jakarta Sans',sans-serif;resize:vertical;outline:none;box-sizing:border-box;transition:border-color 0.2s;background:white;color:#2D3748"
                    onfocus="this.style.borderColor='#1856C2'" onblur="this.style.borderColor='#E2E8F0'"
                    placeholder="Tulis konten artikel di sini...">{{ old('konten', $article->konten) }}</textarea>
          @error('konten') <div style="color:#E53E3E;font-size:12px;margin-top:6px">{{ $message }}</div> @enderror
        </div>

        @if($article->gambar)
        <div style="margin-bottom:16px">
          <label style="display:block;font-size:13px;font-weight:600;color:var(--text-dark);margin-bottom:8px">Gambar Saat Ini</label>
          <img src="{{ asset('storage/' . $article->gambar) }}" alt="{{ $article->judul }}"
               style="max-width:240px;max-height:160px;border-radius:10px;border:1px solid #E2E8F0">
        </div>
        @endif

        <div style="margin-bottom:20px">
          <label for="gambar" style="display:block;font-size:13px;font-weight:600;color:var(--text-dark);margin-bottom:8px">Ganti Gambar (kosongkan jika tidak diubah)</label>
          <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp"
                 style="width:100%;padding:10px 14px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:14px;font-family:'Plus Jakarta Sans',sans-serif;box-sizing:border-box;background:white;color:#2D3748">
          <div style="font-size:11px;color:var(--text-light);margin-top:4px">Format: JPG, PNG, WebP. Maks: 2MB</div>
          @error('gambar') <div style="color:#E53E3E;font-size:12px;margin-top:6px">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px">
          <a href="{{ route('dashboard.artikel.index') }}"
             style="padding:10px 20px;border-radius:8px;font-size:13px;font-weight:600;color:var(--text-light);background:#F7FAFC;border:1px solid #E2E8F0;text-decoration:none;transition:all 0.2s">
            Batal
          </a>
          <button type="submit"
                  style="padding:10px 24px;border-radius:8px;font-size:13px;font-weight:600;color:white;background:var(--pink-accent);border:none;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;gap:6px">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Perbarui Artikel
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('styles')
<style>
  .card-body input::placeholder,
  .card-body textarea::placeholder {
    color: #4A5568 !important;
    opacity: 1;
  }
</style>
@endpush
