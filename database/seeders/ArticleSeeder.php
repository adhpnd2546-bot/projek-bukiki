<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::create([
            'judul' => 'Pengaruh Kelas Ibu Hamil terhadap Pengetahuan Kesehatan Ibu dan Anak',
            'slug' => 'pengaruh-kelas-ibu-hamil',
            'konten' => 'Kelas ibu hamil terbukti berpengaruh signifikan terhadap pengetahuan kesehatan ibu dan anak. Penggunaan media video membantu ibu menyerap informasi dengan lebih efektif untuk persalinan aman.

Penelitian ini bertujuan untuk menganalisis pengaruh kelas ibu hamil terhadap pengetahuan kesehatan ibu dan anak di fasilitas kesehatan tingkat pertama. Metode penelitian menggunakan quasi-experiment dengan pendekatan pretest-posttest control group design.

Hasil penelitian menunjukkan bahwa terdapat peningkatan pengetahuan yang signifikan pada ibu hamil yang mengikuti kelas ibu hamil dibandingkan dengan yang tidak mengikuti. Media video yang digunakan dalam kelas membantu ibu hamil lebih mudah memahami materi yang disampaikan.

Kesimpulan dari penelitian ini adalah kelas ibu hamil efektif dalam meningkatkan pengetahuan kesehatan ibu dan anak, sehingga direkomendasikan untuk diikuti oleh seluruh ibu hamil.',
            'kategori' => 'Edukasi',
            'sumber' => 'Jurnal Keperawatan Silampari, Vol. 6 No. 2, 2023',
            'penulis' => 'Tim Peneliti',
            'status' => 'publish',
            'tanggal_terbit' => '2023-12-01',
        ]);

        Article::create([
            'judul' => 'Fungsi Pemanfaatan Buku KIA terhadap Pengetahuan Kesehatan Ibu',
            'slug' => 'fungsi-pemanfaatan-buku-kia',
            'konten' => 'Analisis hubungan fungsi pencatatan, edukasi, dan komunikasi buku KIA dengan pengetahuan ibu tentang kesehatan ibu dan anak.

Penelitian ini menganalisis hubungan antara fungsi pencatatan, edukasi, dan komunikasi buku KIA dengan pengetahuan ibu tentang kesehatan ibu dan anak. Buku KIA merupakan instrumen penting dalam pemantauan kesehatan ibu dan anak di Indonesia.

Metode penelitian menggunakan pendekatan cross-sectional dengan melibatkan ibu hamil dan ibu yang memiliki balita di wilayah kerja Puskesmas. Data dikumpulkan melalui kuesioner terstruktur dan dianalisis menggunakan uji statistik.

Hasil menunjukkan bahwa fungsi edukasi buku KIA memiliki hubungan paling kuat dengan peningkatan pengetahuan ibu. Ibu yang rutin membaca dan memahami isi buku KIA memiliki pengetahuan yang lebih baik tentang tanda bahaya kehamilan, persalinan, dan perawatan bayi.',
            'kategori' => 'Penelitian',
            'sumber' => 'Jurnal Kesmas UI, Vol. 8 No. 8, 2014',
            'penulis' => 'Tim Peneliti',
            'status' => 'publish',
            'tanggal_terbit' => '2014-08-01',
        ]);

        Article::create([
            'judul' => 'Buku Ajar Kesehatan Ibu dan Anak',
            'slug' => 'buku-ajar-kesehatan-ibu-dan-anak',
            'konten' => 'Acuan penguatan materi imunisasi dan kesehatan ibu dan anak bagi institusi pendidikan Diploma Tiga Kebidanan di Indonesia.

Buku ajar ini disusun sebagai acuan penguatan materi imunisasi dan kesehatan ibu dan anak bagi institusi pendidikan Diploma Tiga Kebidanan di Indonesia. Materi yang disajikan mencakup konsep dasar kesehatan ibu dan anak, pelayanan antenatal, intranatal, postnatal, dan perawatan bayi baru lahir.

Setiap bab dilengkapi dengan tujuan pembelajaran, uraian materi, dan soal latihan untuk memudahkan proses belajar mengajar. Buku ini juga membahas program imunisasi nasional dan jadwal imunisasi yang berlaku di Indonesia.

Buku ajar ini diharapkan dapat menjadi referensi utama bagi mahasiswa kebidanan dalam memahami dan menerapkan konsep kesehatan ibu dan anak secara komprehensif.',
            'kategori' => 'Buku Ajar',
            'sumber' => 'Pusdiklatnakes Kemenkes RI, 2015',
            'penulis' => 'Pusdiklatnakes Kemenkes RI',
            'status' => 'publish',
            'tanggal_terbit' => '2015-06-01',
        ]);

        Article::create([
            'judul' => 'Administrasi Pelayanan Kesehatan Ibu dan Anak',
            'slug' => 'administrasi-pelayanan-kesehatan',
            'konten' => 'Studi mengenai administrasi dan manajemen pelayanan kesehatan ibu dan anak untuk meningkatkan kualitas layanan di fasilitas kesehatan tingkat pertama.

Penelitian ini mengkaji sistem administrasi dan manajemen pelayanan kesehatan ibu dan anak di fasilitas kesehatan tingkat pertama. Administrasi yang baik merupakan kunci dalam meningkatkan kualitas pelayanan kesehatan.

Metode penelitian menggunakan pendekatan kualitatif dengan teknik wawancara mendalam, observasi, dan telaah dokumen. Informan penelitian meliputi bidan, perawat, dan pengelola program KIA di Puskesmas.

Hasil penelitian mengidentifikasi beberapa aspek penting dalam administrasi pelayanan KIA, termasuk pencatatan dan pelaporan, manajemen data pasien, sistem rujukan, dan evaluasi program. Rekomendasi perbaikan diberikan untuk optimalisasi sistem administrasi yang ada.',
            'kategori' => 'Pelayanan',
            'sumber' => 'Journal of Baja Health Science, UNBAJA',
            'penulis' => 'Tim Peneliti',
            'status' => 'publish',
            'tanggal_terbit' => '2020-03-01',
        ]);
    }
}
