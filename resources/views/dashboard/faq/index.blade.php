@extends('layouts.app')

@section('title', 'Tanya Jawab')

@section('content')

<div class="page-header">
  <h1>
    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    Tanya Jawab
  </h1>
  <p>Kelola pertanyaan dari pasien — <strong>{{ $pendingCount }} pertanyaan</strong> menunggu jawaban</p>
</div>

{{-- Filter Tabs --}}
<div class="card" style="margin-bottom:20px">
  <div class="card-body" style="padding:12px 20px">
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
      <a href="{{ route('dashboard.faq.index') }}"
         class="faq-filter-tab {{ $filter === 'all' ? 'active' : '' }}">
        Semua
      </a>
      <a href="{{ route('dashboard.faq.index', ['filter' => 'pending']) }}"
         class="faq-filter-tab {{ $filter === 'pending' ? 'active' : '' }}">
        Belum Dijawab
        @if($pendingCount > 0)
          <span class="faq-pending-badge">{{ $pendingCount }}</span>
        @endif
      </a>
      <a href="{{ route('dashboard.faq.index', ['filter' => 'answered']) }}"
         class="faq-filter-tab {{ $filter === 'answered' ? 'active' : '' }}">
        Sudah Dijawab
      </a>
    </div>
  </div>
</div>

{{-- FAQ List --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">
      <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
      Daftar Pertanyaan
    </div>
  </div>
  <div class="card-body" style="padding:0">
    @forelse($faqs as $faq)
      <div style="display:flex;align-items:flex-start;gap:14px;padding:18px 20px;border-bottom:1px solid #E8EFFA;{{ $faq->status === 'pending' ? 'background:#FFFBEB;' : '' }}">
        {{-- Status Icon --}}
        <div style="flex-shrink:0;margin-top:2px">
          @if($faq->status === 'pending')
            <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#F59E0B,#D97706);display:flex;align-items:center;justify-content:center">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="white"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
          @else
            <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#10B981,#059669);display:flex;align-items:center;justify-content:center">
              <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="white"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
          @endif
        </div>

        {{-- Content --}}
        <div style="flex:1;min-width:0">
          <div style="font-weight:600;font-size:14px;color:var(--text-dark);margin-bottom:4px">
            {{ $faq->question }}
          </div>
          @if($faq->answer)
            <div style="font-size:13px;color:var(--text-light);line-height:1.5;margin-top:6px;padding:10px 14px;background:#F0F7FF;border-radius:8px;border-left:3px solid #1856C2">
              {{ $faq->answer }}
            </div>
          @endif
          <div style="font-size:11px;color:var(--text-light);margin-top:8px">
            Dikirim {{ $faq->created_at->diffForHumans() }}
            @if($faq->answered_at)
              · Dijawab {{ $faq->answered_at->diffForHumans() }}
            @endif
          </div>
        </div>

        {{-- Actions --}}
        <div style="display:flex;gap:6px;flex-shrink:0">
          @if($faq->status === 'pending')
            <a href="{{ route('dashboard.faq.edit', $faq) }}"
               style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:8px;background:#EBF8FF;border:1px solid #BEE3F8;color:#2B6CB0;text-decoration:none;transition:all 0.2s"
               title="Jawab">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </a>
          @else
            <a href="{{ route('dashboard.faq.edit', $faq) }}"
               style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:8px;background:#F0FFF4;border:1px solid #C6F6D5;color:#276749;text-decoration:none;transition:all 0.2s"
               title="Edit Jawaban">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </a>
          @endif
          <form method="POST" action="{{ route('dashboard.faq.destroy', $faq) }}" onsubmit="return confirm('Hapus pertanyaan ini?')">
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
        <svg width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="#CBD5E0"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <h3>Belum ada pertanyaan</h3>
        <p>Pertanyaan dari pasien akan muncul di sini</p>
      </div>
    @endforelse
  </div>
</div>

{{-- Pagination --}}
@if($faqs->hasPages())
<div style="display:flex;justify-content:center;margin-top:20px">
  {{ $faqs->appends(['filter' => $filter])->links() }}
</div>
@endif

@endsection

@push('styles')
<style>
.faq-filter-tab {
  display:inline-flex;align-items:center;gap:6px;
  padding:8px 16px;border-radius:8px;font-size:13px;font-weight:600;
  color:var(--text-light);text-decoration:none;
  background:#F7FAFC;border:1px solid #E2E8F0;
  transition:all 0.2s;
}
.faq-filter-tab:hover {
  background:#EDF2F7;color:var(--text-dark);
}
.faq-filter-tab.active {
  background:var(--pink-accent);color:white;border-color:var(--pink-accent);
}
.faq-pending-badge {
  display:inline-flex;align-items:center;justify-content:center;
  min-width:20px;height:20px;border-radius:10px;
  background:#E53E3E;color:white;font-size:11px;font-weight:700;
  padding:0 6px;
}
.faq-filter-tab.active .faq-pending-badge {
  background:white;color:var(--pink-accent);
}
</style>
@endpush
