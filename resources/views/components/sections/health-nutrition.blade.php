<section class="w-full max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-10">
    <div class="text-center mb-6">
        <h2 class="font-headline-md text-headline-md text-on-surface mb-4">Kesehatan &amp; Gizi</h2>
        <p class="font-body-lg text-body-lg text-on-surface-variant">Alat sederhana untuk memantau kesehatan kehamilan Anda.</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8 items-start">
        {{-- BMI Calculator --}}
        <div class="lg:w-1/2 bg-ice-blue rounded-3xl p-8 ambient-shadow">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Kalkulator BMI Kehamilan</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant">Pantau berat badan ideal untuk mendukung kesehatan Ibu dan Janin.</p>
                </div>
                <div class="bg-primary/10 p-3 rounded-2xl hidden sm:block">
                    <span class="material-symbols-outlined text-primary text-[32px]">monitor_weight</span>
                </div>
            </div>

            <form class="space-y-6">


                {{-- Age --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-outline-variant/30 pb-4">
                    <label class="font-label-lg text-label-lg text-on-surface mb-3 sm:mb-0">Berapa usia Anda?</label>
                    <div class="flex items-center bg-pure-white rounded-lg border border-outline-variant/50 overflow-hidden w-full sm:w-48 focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                        <input class="w-full border-none focus:ring-0 text-body-md py-2 px-4 placeholder:text-outline/50 text-right" id="bmi-age" placeholder="Contoh: 25" type="number"/>
                        <span class="bg-surface-container px-4 py-2 font-body-md text-body-md text-on-surface-variant border-l border-outline-variant/50">tahun</span>
                    </div>
                </div>

                {{-- Height --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-outline-variant/30 pb-4">
                    <label class="font-label-lg text-label-lg text-on-surface mb-3 sm:mb-0">Berapa tinggi Anda?</label>
                    <div class="flex items-center bg-pure-white rounded-lg border border-outline-variant/50 overflow-hidden w-full sm:w-48 focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                        <input class="w-full border-none focus:ring-0 text-body-md py-2 px-4 placeholder:text-outline/50 text-right" id="bmi-height" placeholder="Contoh: 160" type="number"/>
                        <span class="bg-surface-container px-4 py-2 font-body-md text-body-md text-on-surface-variant border-l border-outline-variant/50">cm</span>
                    </div>
                </div>

                {{-- Weight --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-outline-variant/30 pb-4">
                    <label class="font-label-lg text-label-lg text-on-surface mb-3 sm:mb-0">Berapa berat badan Anda?</label>
                    <div class="flex items-center bg-pure-white rounded-lg border border-outline-variant/50 overflow-hidden w-full sm:w-48 focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                        <input class="w-full border-none focus:ring-0 text-body-md py-2 px-4 placeholder:text-outline/50 text-right" id="bmi-weight" placeholder="Contoh: 60" type="number"/>
                        <span class="bg-surface-container px-4 py-2 font-body-md text-body-md text-on-surface-variant border-l border-outline-variant/50">kg</span>
                    </div>
                </div>

                <button class="w-full bg-primary text-pure-white font-label-lg text-label-lg font-bold py-4 rounded-full hover:bg-primary-container transition-colors duration-300 ambient-shadow mt-6" type="button" onclick="hitungBMI()">
                    Hitung
                </button>

                <div class="hidden mt-6 p-6 bg-pure-white rounded-2xl" id="bmi-result">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-headline-sm text-headline-sm text-on-surface">Hasil BMI</span>
                        <span class="text-[2rem] font-bold" id="bmi-value">0</span>
                    </div>
                    <div class="flex items-center gap-3 mb-3">
                        <span class="w-3 h-3 rounded-full" id="bmi-dot"></span>
                        <span class="font-label-lg text-label-lg text-on-surface" id="bmi-category">-</span>
                    </div>
                    <p class="font-body-md text-body-md text-on-surface-variant" id="bmi-desc"></p>
                </div>
            </form>
        </div>

        {{-- Nutrition Education Panel --}}
        <div class="lg:w-1/2 bg-surface-container rounded-3xl p-8 ambient-shadow flex flex-col">
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Panduan Gizi Berdasarkan Berat Bayi</h3>
            <p class="font-body-md text-body-md text-on-surface-variant mb-6">Konsumsi nutrisi yang tepat sangat penting untuk pertumbuhan optimal janin sesuai dengan target berat badannya.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 flex-grow">
                @include('components.cards.nutrition-card', [
                    'bgColor' => 'bg-primary-fixed',
                    'icon' => 'set_meal',
                    'iconColor' => 'text-primary',
                    'title' => 'Kebutuhan Protein',
                    'description' => 'Penting untuk pembentukan sel dan jaringan janin. Perbanyak telur, ikan, dan daging tanpa lemak.'
                ])

                @include('components.cards.nutrition-card', [
                    'bgColor' => 'bg-error-container',
                    'icon' => 'bloodtype',
                    'iconColor' => 'text-error',
                    'title' => 'Zat Besi',
                    'description' => 'Mencegah anemia dan mendukung pasokan oksigen. Konsumsi bayam, daging merah, dan kacang-kacangan.'
                ])

                @include('components.cards.nutrition-card', [
                    'bgColor' => 'bg-tertiary-fixed',
                    'icon' => 'psychiatry',
                    'iconColor' => 'text-tertiary',
                    'title' => 'Asam Folat',
                    'description' => 'Mencegah cacat tabung saraf. Temukan pada sayuran hijau tua, jeruk, dan sereal yang difortifikasi.'
                ])

                @include('components.cards.nutrition-card', [
                    'bgColor' => 'bg-secondary-fixed',
                    'icon' => 'bone',
                    'iconColor' => 'text-secondary',
                    'title' => 'Kalsium',
                    'description' => 'Mendukung pertumbuhan tulang dan gigi bayi. Minum susu, yoghurt, atau konsumsi keju.'
                ])
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function hitungBMI() {
    const height = parseFloat(document.getElementById('bmi-height').value);
    const weight = parseFloat(document.getElementById('bmi-weight').value);

    if (!height || !weight || height <= 0 || weight <= 0) {
        if (typeof showToast === 'function') {
            showToast('Harap isi tinggi dan berat badan dengan benar', 'error');
        } else {
            alert('Harap isi tinggi dan berat badan dengan benar');
        }
        return;
    }

    const heightM = height / 100;
    const bmi = weight / (heightM * heightM);
    const rounded = Math.round(bmi * 10) / 10;

    let category, desc, color;
    if (bmi < 18.5) {
        category = 'Kurus';
        desc = 'Anda berada di bawah berat badan ideal. Disarankan untuk meningkatkan asupan nutrisi guna mendukung kesehatan janin.';
        color = '#f59e0b';
    } else if (bmi < 25) {
        category = 'Normal';
        desc = 'Berat badan Anda ideal. Pertahankan pola makan sehat dan rutin konsultasi dengan bidan.';
        color = '#10b981';
    } else if (bmi < 30) {
        category = 'Kelebihan Berat Badan';
        desc = 'Anda memiliki kelebihan berat badan. Konsultasikan dengan bidan untuk pengaturan pola makan yang tepat.';
        color = '#f97316';
    } else {
        category = 'Obesitas';
        desc = 'Anda berada dalam kategori obesitas. Sangat disarankan untuk berkonsultasi dengan bidan secara rutin.';
        color = '#ef4444';
    }

    document.getElementById('bmi-value').textContent = rounded;
    document.getElementById('bmi-category').textContent = category;
    document.getElementById('bmi-desc').textContent = desc;
    document.getElementById('bmi-dot').style.backgroundColor = color;
    document.getElementById('bmi-result').classList.remove('hidden');
}
</script>
@endpush
