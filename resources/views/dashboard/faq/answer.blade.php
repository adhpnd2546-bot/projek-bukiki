@extends('layouts.app')

@section('title', 'Jawab Pertanyaan')

@section('content')

<div class="page-header">
  <h1>
    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
    Jawab Pertanyaan
  </h1>
  <p>Berikan jawaban untuk pertanyaan pasien</p>
</div>

<div style="max-width:720px">
  {{-- Question Card --}}
  <div class="card" style="margin-bottom:20px">
    <div class="card-header">
      <div class="card-title">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Pertanyaan Pasien
      </div>
      <span class="badge {{ $faq->status === 'pending' ? 'badge-orange' : 'badge-green' }}">
        {{ $faq->status === 'pending' ? 'Belum Dijawab' : 'Sudah Dijawab' }}
      </span>
    </div>
    <div class="card-body">
      <div style="font-size:16px;font-weight:600;color:var(--text-dark);line-height:1.6;padding:12px 16px;background:#F7FAFC;border-radius:10px;border-left:4px solid var(--pink-accent)">
        {{ $faq->question }}
      </div>
      <div style="font-size:12px;color:var(--text-light);margin-top:10px">
        Dikirim {{ $faq->created_at->format('d M Y, H:i') }} ({{ $faq->created_at->diffForHumans() }})
      </div>
    </div>
  </div>

  {{-- Answer Form --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title">
        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
        Tulis Jawaban
      </div>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('dashboard.faq.update', $faq) }}">
        @csrf
        @method('PUT')

        <div style="margin-bottom:20px">
          <label for="answer" style="display:block;font-size:13px;font-weight:600;color:var(--text-dark);margin-bottom:8px">
            Jawaban Anda
          </label>
          <textarea
            id="answer"
            name="answer"
            rows="6"
            placeholder="Ketik jawaban Anda di sini..."
            style="width:100%;padding:14px 16px;border:1.5px solid #E2E8F0;border-radius:10px;font-size:14px;line-height:1.6;font-family:'Plus Jakarta Sans',sans-serif;resize:vertical;transition:border-color 0.2s;outline:none;box-sizing:border-box"
            onfocus="this.style.borderColor='#1856C2'"
            onblur="this.style.borderColor='#E2E8F0'"
            required
          >{{ old('answer', $faq->answer) }}</textarea>
          @error('answer')
            <div style="color:#E53E3E;font-size:12px;margin-top:6px">{{ $message }}</div>
          @enderror
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap">
          <a href="{{ route('dashboard.faq.index') }}"
             style="padding:10px 20px;border-radius:8px;font-size:13px;font-weight:600;color:var(--text-light);background:#F7FAFC;border:1px solid #E2E8F0;text-decoration:none;transition:all 0.2s">
            Batal
          </a>
          <button type="submit"
                  style="padding:10px 24px;border-radius:8px;font-size:13px;font-weight:600;color:white;background:var(--pink-accent);border:none;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;gap:6px">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Simpan Jawaban
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
