<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Pengaruh Kelas Ibu Hamil terhadap Pengetahuan Kesehatan Ibu dan Anak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
</head>
<body class="bg-[#F4F9FF] font-['Plus_Jakarta_Sans'] text-[#111c2d] min-h-screen pt-24 pb-12">

    <div class="max-w-4xl mx-auto px-6">
        <div class="flex items-center gap-2 text-sm text-slate-500 mb-4">
            <a href="{{ url('/klinik') }}" class="hover:text-primary">Beranda</a>
            <span>&gt;</span>
            <a href="{{ url('/klinik/artikel') }}" class="hover:text-primary">Artikel</a>
            <span>&gt;</span>
            <span class="truncate max-w-[200px]">Pengaruh Kelas Ibu Hamil...</span>
        </div>

        <span class="inline-block bg-blue-100 text-primary text-xs font-bold px-3 py-1 rounded-full mb-4">Edukasi</span>

        <h1 class="text-3xl md:text-4xl font-bold text-[#09436b] leading-tight mb-6">
            Pengaruh Kelas Ibu Hamil terhadap Pengetahuan Kesehatan Ibu dan Anak
        </h1>

        <div class="flex flex-wrap items-center gap-6 text-sm text-slate-500 mb-8 border-b border-slate-200/60 pb-6">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">person</span> Tim Peneliti
            </div>
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">calendar_month</span> Friday, 1 December 2023
            </div>
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">link</span> 
                <span class="truncate">Sumber: Jurnal Keperawatan Silampari, Vol. 6 No. 2, 2023</span>
            </div>
        </div>

        <div class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-slate-100 space-y-6 leading-relaxed text-slate-700">
            <p>
                Kelas ibu hamil terbukti berpengaruh signifikan terhadap pengetahuan kesehatan ibu dan anak. Penggunaan media video membantu ibu menyerap informasi dengan lebih efektif untuk persalinan aman.
            </p>
            <p>
                Penelitian ini bertujuan untuk menganalisis pengaruh kelas ibu hamil terhadap pengetahuan kesehatan ibu dan anak di fasilitas kesehatan tingkat pertama. Metode penelitian menggunakan <i>quasi-experiment</i> dengan pendekatan <i>pretest-posttest control group design</i>.
            </p>
            <p>
                Hasil penelitian menunjukkan bahwa terdapat peningkatan pengetahuan yang signifikan pada ibu hamil yang mengikuti kelas ibu hamil dibandingkan dengan yang tidak mengikuti. Media video yang digunakan dalam kelas membantu ibu hamil lebih mudah memahami materi yang disampaikan.
            </p>
            <p>
                Kesimpulan dari penelitian ini adalah kelas ibu hamil efektif dalam meningkatkan pengetahuan kesehatan ibu dan anak, sehingga direkomendasikan untuk diikuti oleh seluruh ibu hamil.
            </p>

            <div class="pt-6 border-t border-slate-100 flex flex-wrap gap-4">
                <a href="{{ asset('assets/documents/Faktor Kejadian Stunting pada Balita.pdf') }}" 
                   download
                   class="inline-flex items-center gap-2 bg-[#ffddb8] text-[#2a1700] font-bold py-3 px-6 rounded-2xl hover:bg-[#ffa515] hover:text-white transition-all duration-300 shadow-sm hover:-translate-y-0.5 transform">
                    <span class="material-symbols-outlined text-[20px]">download</span>
                    Unduh File PDF (Full Text)
                </a>

                <a href="https://journal.ipm2kpe.or.id/index.php/JKS/article/view/6225" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="inline-flex items-center gap-2 bg-[#09436b] text-white font-bold py-3 px-6 rounded-2xl hover:bg-[#2b5b84] transition-all duration-300 shadow-sm hover:-translate-y-0.5 transform">
                    <span class="material-symbols-outlined text-[20px]">open_in_new</span>
                    Baca Jurnal Asli
                </a>
            </div>
        </div>
            <section class="mt-16 pt-12 border-t border-slate-200">
                <h3 class="text-2xl font-bold text-[#09436b] mb-8">Artikel Edukasi Lainnya</h3>
                
                <div class="grid md:grid-cols-3 gap-6">
                    @forelse($recent as $related)
                        <a href="{{ route('klinik.artikel.show', $related->slug) }}" 
                        class="group bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300">
                            <h4 class="font-bold text-[#09436b] group-hover:text-blue-700 leading-snug mb-3">
                                {{ $related->judul }}
                            </h4>
                            <p class="text-xs text-slate-400">
                                {{ \Carbon\Carbon::parse($related->tanggal_terbit)->format('d F Y') }}
                            </p>
                        </a>
                    @empty
                        <p class="text-slate-500 italic">Belum ada artikel edukasi lainnya.</p>
                    @endforelse
                </div>
            </section>

            <section class="mt-16 bg-[#09436b] rounded-3xl p-10 md:p-12 text-center text-white shadow-2xl">
                <h3 class="text-2xl md:text-3xl font-bold mb-4">Butuh Konsultasi Lanjut?</h3>
                <p class="mb-8 opacity-90 max-w-lg mx-auto leading-relaxed">
                    Masih memiliki pertanyaan seputar kesehatan ibu dan anak? Konsultasikan kondisi Anda secara personal dengan bidan kami.
                </p>
                <a href="https://wa.me/6281331818260?text=Halo%20PMB%20Sri%20Andayani%2C%20saya%20ingin%20konsultasi." target="_blank" 
                class="inline-flex items-center gap-3 bg-[#ffddb8] text-[#2a1700] px-8 py-4 rounded-full font-bold text-lg hover:bg-[#ffa515] transition-all hover:scale-105">
                    <span class="material-symbols-outlined">chat</span>
                    Chat Bidan Sekarang
                </a>
            </section>
        <div class="mt-6 bg-[#e7eeff]/50 border border-[#d8e3fb]/50 p-5 rounded-2xl">
            <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold mb-1">Sumber:</p>
            <p class="text-sm font-semibold text-[#2b5b84]">Jurnal Keperawatan Silampari, Vol. 6 No. 2, 2023</p>
        </div>
    </div>

</body>
</html>