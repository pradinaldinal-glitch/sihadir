<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    // Daftar nama bulan dalam Bahasa Indonesia
    private function namaBulan(): array
    {
        return [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    }

    // Menghitung rekap kehadiran tiap siswa di satu kelas pada bulan & tahun tertentu
    private function hitungRekap($kelasId, int $bulan, int $tahun)
    {
        // Fungsi kecil untuk membuat syarat: status tertentu + bulan + tahun
        $hitung = function (string $status) use ($bulan, $tahun) {
            return function ($query) use ($status, $bulan, $tahun) {
                $query->where('status', $status)
                      ->whereYear('tanggal', $tahun)
                      ->whereMonth('tanggal', $bulan);
            };
        };

        return Siswa::where('kelas_id', $kelasId)
            ->orderBy('nama')
            ->withCount([
                'kehadiran as hadir' => $hitung('hadir'),
                'kehadiran as izin'  => $hitung('izin'),
                'kehadiran as sakit' => $hitung('sakit'),
                'kehadiran as alpa'  => $hitung('alpa'),
            ])
            ->get()
            ->map(function ($s) {
                $total = $s->hadir + $s->izin + $s->sakit + $s->alpa;
                $s->total   = $total;
                $s->persen  = $total > 0 ? round($s->hadir / $total * 100, 1) : 0;
                return $s;
            });
    }

    // Halaman laporan di layar (pratinjau)
    public function index(Request $request)
    {
        $request->validate([
            'kelas_id' => 'nullable|exists:kelas,id',
            'bulan'    => 'nullable|integer|between:1,12',
            'tahun'    => 'nullable|integer|between:2000,2100',
        ]);

        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $bulan       = (int) ($request->bulan ?? now()->month);
        $tahun       = (int) ($request->tahun ?? now()->year);
        $kelasId     = $request->kelas_id;
        $namaBulan   = $this->namaBulan();

        $kelas = null;
        $rekap = collect();

        if ($kelasId) {
            $kelas = Kelas::findOrFail($kelasId);
            $rekap = $this->hitungRekap($kelasId, $bulan, $tahun);
        }

        return view('laporan.index', compact(
            'daftarKelas', 'kelas', 'kelasId', 'bulan', 'tahun', 'namaBulan', 'rekap'
        ));
    }

    // Membuat dan mengunduh file PDF
    public function pdf(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'bulan'    => 'required|integer|between:1,12',
            'tahun'    => 'required|integer|between:2000,2100',
        ]);

        $bulan     = (int) $request->bulan;
        $tahun     = (int) $request->tahun;
        $kelas     = Kelas::findOrFail($request->kelas_id);
        $rekap     = $this->hitungRekap($kelas->id, $bulan, $tahun);
        $namaBulan = $this->namaBulan();
        $guru      = auth()->user()->name;

        $pdf = Pdf::loadView('laporan.pdf', compact('kelas', 'bulan', 'tahun', 'namaBulan', 'rekap', 'guru'))
            ->setPaper('a4', 'portrait');

        $namaFile = 'laporan-kehadiran-' . Str::slug($kelas->nama_kelas) . "-{$tahun}-{$bulan}.pdf";

        return $pdf->download($namaFile);
    }
}