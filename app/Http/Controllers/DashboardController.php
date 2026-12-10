<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = now()->toDateString();
        $bulan   = now()->month;
        $tahun   = now()->year;

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $periode = $namaBulan[$bulan] . ' ' . $tahun;

        // ---------- Kartu statistik ----------
        $totalKelas = Kelas::count();
        $totalSiswa = Siswa::count();

        $hadirHariIni    = Kehadiran::whereDate('tanggal', $hariIni)->where('status', 'hadir')->count();
        $tercatatHariIni = Kehadiran::whereDate('tanggal', $hariIni)->count();

        // ---------- Grafik donat: jumlah per status bulan ini ----------
        $perStatus = Kehadiran::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $dataStatus = [];
        foreach (['hadir', 'izin', 'sakit', 'alpa'] as $s) {
            $dataStatus[] = (int) ($perStatus[$s] ?? 0);
        }

        $totalBulanIni = array_sum($dataStatus);
        $persenHadir   = $totalBulanIni > 0 ? round($dataStatus[0] / $totalBulanIni * 100, 1) : 0;

        // ---------- Grafik garis: siswa hadir 7 hari terakhir ----------
        $labelTren = [];
        $dataTren  = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = now()->subDays($i);
            $labelTren[] = $tgl->format('d/m');
            $dataTren[]  = Kehadiran::whereDate('tanggal', $tgl->toDateString())
                ->where('status', 'hadir')
                ->count();
        }

        // ---------- Grafik batang: persen hadir per kelas bulan ini ----------
        $labelKelas = [];
        $dataKelas  = [];
        foreach (Kelas::orderBy('nama_kelas')->get() as $k) {
            $dasar = Kehadiran::whereHas('siswa', function ($q) use ($k) {
                    $q->where('kelas_id', $k->id);
                })
                ->whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan);

            $total = (clone $dasar)->count();
            $hadir = (clone $dasar)->where('status', 'hadir')->count();

            $labelKelas[] = $k->nama_kelas;
            $dataKelas[]  = $total > 0 ? round($hadir / $total * 100, 1) : 0;
        }

        // ---------- Inovasi: 5 siswa dengan alpa terbanyak bulan ini ----------
        $sering = Siswa::with('kelas')
            ->withCount(['kehadiran as total_alpa' => function ($q) use ($tahun, $bulan) {
                $q->where('status', 'alpa')
                  ->whereYear('tanggal', $tahun)
                  ->whereMonth('tanggal', $bulan);
            }])
            ->having('total_alpa', '>', 0)
            ->orderByDesc('total_alpa')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'periode', 'totalKelas', 'totalSiswa', 'hadirHariIni', 'tercatatHariIni',
            'dataStatus', 'totalBulanIni', 'persenHadir',
            'labelTren', 'dataTren', 'labelKelas', 'dataKelas', 'sering'
        ));
    }
}