<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    /**
     * Halaman FAQ publik — tampilkan FAQ yang sudah dijawab + form kirim pertanyaan.
     */
    public function index()
    {
        $faqs = Faq::answered()->latest('answered_at')->get();

        return view('pages.faq', compact('faqs'));
    }

    /**
     * Pasien mengirim pertanyaan baru (public, tanpa login).
     */
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:1000',
        ]);

        Faq::create([
            'question' => $request->question,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pertanyaan Anda berhasil dikirim! Bidan kami akan segera menjawab.');
    }

    // ─── Dashboard (Authenticated) ────────────────────────────────────────────

    /**
     * Daftar semua pertanyaan di dashboard bidan.
     */
    public function dashboard(Request $request)
    {
        $filter = $request->get('filter', 'all');

        $query = Faq::latest();

        if ($filter === 'pending') {
            $query->pending();
        } elseif ($filter === 'answered') {
            $query->answered();
        }

        $faqs = $query->paginate(10);
        $pendingCount = Faq::pending()->count();

        return view('dashboard.faq.index', compact('faqs', 'filter', 'pendingCount'));
    }

    /**
     * Form jawab pertanyaan.
     */
    public function edit(Faq $faq)
    {
        return view('dashboard.faq.answer', compact('faq'));
    }

    /**
     * Simpan jawaban dari bidan.
     */
    public function update(Request $request, Faq $faq)
    {
        $request->validate([
            'answer' => 'required|string|max:2000',
        ]);

        $faq->update([
            'answer' => $request->answer,
            'status' => 'answered',
            'answered_at' => now(),
        ]);

        return redirect()->route('dashboard.faq.index')->with('success', 'Jawaban berhasil disimpan!');
    }

    /**
     * Hapus pertanyaan.
     */
    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('dashboard.faq.index')->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
