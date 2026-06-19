@extends('layouts.app')

@section('title', 'Artikel')

@section('content')

<div class="page-header">
  <h1>
    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
    Artikel
  </h1>
  <p>Kelola artikel edukasi kesehatan</p>
</div>

<div style="display:flex;justify-content:flex-end;margin-bottom:20px">
  <a href="{{ route('dashboard.artikel.create') }}" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:8px;font-size:13px;font-weight:600;color:white;background:var(--pink-accent);text-decoration:none;transition:all 0.2s">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Tambah Artikel
  </a>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title">
      <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
      Daftar Artikel
    </div>
    <span class="badge badge-green">{{ $articles->total() }} artikel</span>
  </div>
  <div class="card-body" style="padding:0">
    @forelse($articles as $article)
      <div style="display:flex;align-items:center;gap:14px;padding:16px 20px;border-bottom:1px solid #E8EFFA">
        {{-- Thumbnail --}}
        <div style="width:56px;height:56px;border-radius:10px;overflow:hidden;flex-shrink:0;background:#E8EFFA">
          @if($article->gambar)
            <img src="{{ asset('storage/' . $article->gambar) }}" alt="{{ $article->judul }}" style="width:100%;height:100%;object-fit:cover"/>
          @else
            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#E8EFFA,#D8E3FB)">
              <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#1856C2"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
          @endif
        </div>

        {{-- Content --}}
        <div style="flex:1;min-width:0">
          <div style="font-weight:600;font-size:14px;color:var(--text-dark);margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
            {{ $article->judul }}
          </div>
          <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--text-light)">
            <span>{{ $article->kategori }}</span>
            <span>·</span>
            <span class="badge {{ $article->status === 'publish' ? 'badge-green' : 'badge-orange' }}" style="font-size:10px;padding:2px 8px">
              {{ $article->status === 'publish' ? 'Dipublikasikan' : 'Draft' }}
            </span>
            @if($article->tanggal_terbit)
              <span>·</span>
              <span>{{ $article->tanggal_terbit->isoFormat('D MMM Y') }}</span>
            @endif
          </div>
        </div>

        {{-- Actions --}}
        <div style="display:flex;gap:6px;flex-shrink:0">
          <a href="{{ route('dashboard.artikel.edit', $article) }}"
             style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:8px;background:#EBF8FF;border:1px solid #BEE3F8;color:#2B6CB0;text-decoration:none;transition:all 0.2s"
             title="Edit">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
          </a>
          <form method="POST" action="{{ route('dashboard.artikel.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:8px;background:#FFF5F5;border:1px solid #FED7D7;color:#C53030;cursor:pointer;transition:all 0.2s"
                    title="Hapus">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
          </form>
        </div>
      </div>
    @empty
      <div class="no-data" style="padding:50px">
        <svg width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="#CBD5E0"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
        <h3>Belum ada artikel</h3>
        <p>Klik "Tambah Artikel" untuk membuat artikel pertama</p>
      </div>
    @endforelse
  </div>
</div>

@if($articles->hasPages())
<div style="display:flex;justify-content:center;margin-top:20px">
  {{ $articles->links() }}
</div>
@endif

@endsection
