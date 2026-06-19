<?php

namespace App\Http\Controllers;

class LokasiController extends Controller
{
    public function index()
    {
        $clinic = [
                'name' => 'PMB Sri Andayani Pusat',
                'rating' => '4.9',
                'description' => 'Cabang utama kami dengan fasilitas terlengkap dan tenaga medis spesialis yang siap melayani Anda 24 jam setiap hari.',
                'address' => 'Jl. Simpang, Golek, Karangduren, Pakisaji, Malang',
                'hours' => 'Senin - Minggu: Buka 24 Jam',
                'phone' => '(021) 555-0123',
                
                // TEMPELKAN LINK EMBED GOOGLE MAPS ASLI KAMU DI SINI
                'image' => 'https://maps.app.goo.gl/MnWiv9wsJJBSJToJ6', 
            ];

        $services = [
            [
                'title' => 'Kesehatan Ibu & Anak (KIA)',
                'description' => 'Pemeriksaan rutin, imunisasi, dan pemantauan tumbuh kembang buah hati Anda.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDnjcl_UvJwimskvQSHdBozIdGTaZDaLJdpxYhmU39rIadLXlxQKKFFOvTGYS6N4GP2NDno32GYZuErCu_FlGGHPS8b5XtivxMCZtHKTGzKUgDZmI-KAy6hTtrhGPg4j8H5LtxadDcdpt0AyvvJGYwu96d6I3yecZjnKnRDehgdGRlr6v2U5O75QSbvTiIspeZ_HL2hExHcn6DPTclZf18KdKIM3WPiKRF6pNxqVLufgvNEScbXHvQEZeGpTULPdjQe9ffjfVqcmPs',
            ],
            [
                'title' => 'Keluarga Berencana (KB)',
                'description' => 'Konsultasi dan layanan kontrasepsi yang aman dan terpercaya.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAlErYwCf9-injDSFGnbqOWKPVdGlyqkmTpfQKp7CNEQEASPHQgRyGqkMB5t-ICWEzNykx-lWtWyna18baeutnNrNdcZSggFvpQZTQV_oKMDYv5rKrJqInFj-ePbVNLEoLnj6DjwYKnLzFGzm-i6xKDzHS-J4tsmRwblNAKRBIiEk8eEq-Au_TX33FHoqk1ShEEWsW9xI6S58TWbQCBt96IQnN-PuCdG2ilgOzYNeiy2SOR7RLuPCgTcjaoNIecCCu_T8Pw1nkt82Y',
            ],
            [
                'title' => 'MTBS (Manajemen Terpadu Balita Sakit)',
                'description' => 'Penanganan komprehensif untuk balita sakit dengan pendekatan terpadu.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCbjoFgTg2-Gpm5qlV0GWlcpK3Rykgos70VV6rQiYhKtx3XYsGazCnOfMGh3Ly8_-TERqCd8PHyT2eWJv7gD3GoR43wur3vaIHamLVovlvHh1X69tz1qr7EILlGK_AT_yr77TKUBwE2GZEW7Rw5MhOCVoebz9rgmvAUmmu0ZmTnh9fj8FjxM0J_SuP2Aujw4QZRb7O4lphXf3I9abh9h4u7hGHH1skMpBU8TaK_TjPBYq_fGCMXbSG8By21FMG74PAX6IA4BW7wfvE',
            ],
        ];

        return view('pages.lokasi', compact('clinic', 'services'));
    }
}
