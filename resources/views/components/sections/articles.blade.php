<section class="w-full max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop py-16 md:py-24">
    <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
        <div>
            <h2 class="font-headline-md text-headline-md text-on-surface mb-2">Artikel Pilihan</h2>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">Informasi medis terkini yang disusun dengan bahasa yang mudah dipahami, khusus untuk ibu hamil.</p>
        </div>
        <div class="flex bg-surface-container rounded-full p-1 self-start md:self-end">
            <button class="px-6 py-2 rounded-full bg-pure-white text-primary font-label-lg text-label-lg shadow-sm">Sedang Tren</button>
            <button class="px-6 py-2 rounded-full text-on-surface-variant font-label-lg text-label-lg hover:text-primary transition-colors">Terbaru</button>
        </div>
    </div>

    {{-- Bento Grid Layout --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        {{-- Main Feature Card: Kelas Ibu Hamil --}}
        <a class="md:col-span-2 group bg-pure-white rounded-2xl md:rounded-[2rem] overflow-hidden ambient-shadow flex flex-col md:flex-row transition-transform duration-300 hover:scale-[1.02]" href="https://pdfs.semanticscholar.org/37f5/c476d4aa2e580c86ebad909f426142bbb30a.pdf" target="_blank" rel="noopener">
            <div class="md:w-1/2 h-64 md:h-auto bg-surface-container-high relative overflow-hidden">
                <img alt="Kelas ibu hamil untuk edukasi kesehatan" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="{{ asset('assets/images/articles/kelas-ibu-hamil.png') }}"/>
                <div class="absolute top-4 left-4 bg-pure-white/90 backdrop-blur-sm px-3 py-1 rounded-full font-label-md text-label-md text-primary">Edukasi</div>
            </div>
            <div class="md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4 group-hover:text-primary transition-colors">Pengaruh Kelas Ibu Hamil terhadap Pengetahuan Kesehatan Ibu dan Anak</h3>
                <p class="font-body-md text-body-md text-on-surface-variant line-clamp-3 mb-6">Kelas ibu hamil terbukti berpengaruh signifikan terhadap pengetahuan kesehatan ibu dan anak. Penggunaan media video membantu ibu menyerap informasi dengan lebih efektif untuk persalinan aman.</p>
                <div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md mb-4">
                    <span class="material-symbols-outlined text-[16px]">school</span>
                    <span>Jurnal Keperawatan Silampari, Vol. 6 No. 2, 2023</span>
                </div>
                <div class="flex items-center text-primary font-label-lg text-label-lg mt-auto">
                    Baca Selengkapnya
                    <span class="material-symbols-outlined ml-2 text-[18px]">arrow_right_alt</span>
                </div>
            </div>
        </a>

        {{-- Card: Buku KIA --}}
        <a class="group bg-pure-white rounded-2xl overflow-hidden ambient-shadow flex flex-col transition-transform duration-300 hover:-translate-y-2" href="https://scholarhub.ui.ac.id/kesmas/vol8/iss8/3/" target="_blank" rel="noopener">
            <div class="h-48 bg-surface-container-high relative overflow-hidden">
                <img alt="Buku kesehatan ibu dan anak KIA" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="{{ asset('assets/images/articles/buku-kia.png') }}"/>
                <div class="absolute top-4 left-4 bg-pure-white/90 backdrop-blur-sm px-3 py-1 rounded-full font-label-md text-label-md text-primary">Penelitian</div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <h3 class="font-headline-sm text-headline-sm text-on-surface text-[20px] mb-3 group-hover:text-primary transition-colors">Fungsi Pemanfaatan Buku KIA terhadap Pengetahuan Kesehatan Ibu</h3>
                <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-4 text-[14px]">Analisis hubungan fungsi pencatatan, edukasi, dan komunikasi buku KIA dengan pengetahuan ibu tentang kesehatan ibu dan anak.</p>
                <div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md mt-auto">
                    <span class="material-symbols-outlined text-[16px]">school</span>
                    <span>Jurnal Kesmas UI, Vol. 8 No. 8, 2014</span>
                </div>
            </div>
        </a>

        {{-- Card: Buku Ajar Kesehatan Ibu dan Anak --}}
        <a class="group bg-pure-white rounded-2xl overflow-hidden ambient-shadow flex flex-col transition-transform duration-300 hover:-translate-y-2" href="https://repository.stikesbcm.ac.id/id/eprint/323/1/Buku%20Ajar%20-%20Kesehatan%20Ibu%20dan%20Anak.pdf" target="_blank" rel="noopener">
            <div class="h-48 bg-surface-container-high relative overflow-hidden">
                <img alt="Buku ajar kesehatan ibu dan anak" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="{{ asset('assets/images/articles/kesehatan-ibu-anak.png') }}"/>
                <div class="absolute top-4 left-4 bg-pure-white/90 backdrop-blur-sm px-3 py-1 rounded-full font-label-md text-label-md text-primary">Buku Ajar</div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <h3 class="font-headline-sm text-headline-sm text-on-surface text-[20px] mb-3 group-hover:text-primary transition-colors">Buku Ajar Kesehatan Ibu dan Anak</h3>
                <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-4 text-[14px]">Acuan penguatan materi imunisasi dan kesehatan ibu dan anak bagi institusi pendidikan Diploma Tiga Kebidanan di Indonesia.</p>
                <div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md mt-auto">
                    <span class="material-symbols-outlined text-[16px]">menu_book</span>
                    <span>Pusdiklatnakes Kemenkes RI, 2015</span>
                </div>
            </div>
        </a>

        {{-- Main Feature Card (Bottom): Pelayanan Kesehatan --}}
        <a class="md:col-span-2 group bg-pure-white rounded-2xl md:rounded-[2rem] overflow-hidden ambient-shadow flex flex-col md:flex-row transition-transform duration-300 hover:scale-[1.02]" href="https://ejournal.lppm-unbaja.ac.id/index.php/adkes/article/view/4301" target="_blank" rel="noopener">
            <div class="md:w-1/2 h-64 md:h-auto bg-surface-container-high relative overflow-hidden">
                <img alt="Pelayanan kesehatan ibu dan anak di klinik" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="{{ asset('assets/images/articles/pelayanan-kesehatan.png') }}"/>
                <div class="absolute top-4 left-4 bg-pure-white/90 backdrop-blur-sm px-3 py-1 rounded-full font-label-md text-label-md text-primary">Pelayanan</div>
            </div>
            <div class="md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-4 group-hover:text-primary transition-colors">Administrasi Pelayanan Kesehatan Ibu dan Anak</h3>
                <p class="font-body-md text-body-md text-on-surface-variant line-clamp-3 mb-6">Studi mengenai administrasi dan manajemen pelayanan kesehatan ibu dan anak untuk meningkatkan kualitas layanan di fasilitas kesehatan tingkat pertama.</p>
                <div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md mb-4">
                    <span class="material-symbols-outlined text-[16px]">school</span>
                    <span>Journal of Baja Health Science, UNBAJA</span>
                </div>
                <div class="flex items-center text-primary font-label-lg text-label-lg mt-auto">
                    Baca Selengkapnya
                    <span class="material-symbols-outlined ml-2 text-[18px]">arrow_right_alt</span>
                </div>
            </div>
        </a>
    </div>
</section>
