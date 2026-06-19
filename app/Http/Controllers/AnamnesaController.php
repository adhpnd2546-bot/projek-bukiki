<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class AnamnesaController extends Controller
{
    public function pilihPasien(Request $request)
    {
        $query = Pasien::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $pasien = $query->latest()->paginate(10)->withQueryString();

        return view('pelayanan.pilih-pasien', compact('pasien'));
    }

    public function show(Pasien $pasien)
    {
        $anamnesa = $pasien->latestAnamnesa;
        $pemeriksaan = $pasien->latestPemeriksaanFisik;
        $diagnosis = $pasien->latestDiagnosis;

        return view('anamnesa.form', compact('pasien', 'anamnesa', 'pemeriksaan', 'diagnosis'));
    }

    public function store(Request $request, Pasien $pasien)
    {
        $validated = $request->validate([
            'nama_petugas' => ['required', 'string', 'max:100'],
            'keluhan' => ['required', 'string'],
            'riwayat_pasien' => ['nullable', 'string'],
            'status_hamil' => ['required', 'in:0,1'],
            'poli' => ['required', 'in:KIA,KB,MTBS'],
            'kesadaran' => ['required', 'in:Komposmentis,Somnolen,Sopor,Koma'],
            'td_sistolik' => ['required', 'integer', 'min:50', 'max:300'],
            'td_diastolik' => ['required', 'integer', 'min:30', 'max:200'],
            'nadi' => ['required', 'integer', 'min:30', 'max:250'],
            'suhu' => ['required', 'numeric', 'min:30', 'max:45'],
            'nafas_rr' => ['required', 'integer', 'min:5', 'max:60'],
            'tinggi_badan' => ['required', 'numeric', 'min:1', 'max:250'],
            'berat_badan' => ['required', 'numeric', 'min:0.5', 'max:300'],
            'lingkar_lengan' => ['nullable', 'numeric'],
            'lingkar_perut' => ['nullable', 'numeric'],
            'anc_terpadu' => ['required', 'in:Belum,Sudah'],
            'diagnosa' => ['required', 'string'],
            'resep_obat' => ['nullable', 'string'],
            'edukasi' => ['nullable', 'string'],
            'tanggal_pengingat' => ['nullable', 'date'],
        ], [
            'nama_petugas.required' => 'Nama petugas wajib diisi.',
            'keluhan.required' => 'Keluhan wajib diisi.',
            'poli.required' => 'Poli tujuan wajib dipilih.',
            'diagnosa.required' => 'Diagnosa wajib diisi.',
        ]);

        $validated['status_hamil'] = (bool) $validated['status_hamil'];

        // Pastikan tanggal pengingat hanya disimpan jika poli adalah KB
        if (($validated['poli'] ?? '') !== 'KB') {
            $validated['tanggal_pengingat'] = null;
        }

        $pasien->anamnesa()->create($validated);
        $pasien->pemeriksaanFisik()->create($validated);
        $pasien->diagnosis()->create($validated);

        return redirect()->route('anamnesa.selesai', $pasien)
            ->with('success', 'Semua pemeriksaan berhasil disimpan! ✅');
    }

    public function selesai(Pasien $pasien)
    {
        $pasien->load(['latestAnamnesa', 'latestPemeriksaanFisik', 'latestDiagnosis']);

        return view('anamnesa.selesai', compact('pasien'));
    }
}
