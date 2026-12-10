<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KehadiranController extends Controller
{
        // Riwayat kehadiran + pencarian + filter kelas, status, rentang tanggal
    public function index(Request $request)
    {
        $kehadiran = Kehadiran::with('siswa.kelas')
            ->when($request->q, function ($query, $cari) {
                $query->whereHas('siswa', function ($s) use ($cari) {
                    $s->where('nama', 'like', "%{$cari}%")
                      ->orWhere('nis', 'like', "%{$cari}%");
                });
            })
            ->when($request->kelas_id, function ($query, $kelasId) {
                $query->whereHas('siswa', function ($s) use ($kelasId) {
                    $s->where('kelas_id', $kelasId);
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->dari, function ($query, $dari) {
                $query->whereDate('tanggal', '>=', $dari);
            })
            ->when($request->sampai, function ($query, $sampai) {
                $query->whereDate('tanggal', '<=', $sampai);
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $daftarKelas = Kelas::orderBy('nama_kelas')->get();

        return view('kehadiran.index', compact('kehadiran', 'daftarKelas'));
    }

    // Halaman input: pilih kelas + tanggal, lalu tampil daftar siswa
    public function create(Request $request)
    {
        $request->validate([
            'kelas_id' => 'nullable|exists:kelas,id',
            'tanggal'  => 'nullable|date',
        ]);

        $kelas   = Kelas::orderBy('nama_kelas')->get();
        $kelasId = $request->kelas_id;
        $tanggal = $request->tanggal
            ? Carbon::parse($request->tanggal)->toDateString()
            : now()->toDateString();

        $siswa = collect();
        $absen = collect();

        if ($kelasId) {
            $siswa = Siswa::where('kelas_id', $kelasId)->orderBy('nama')->get();

            // Ambil catatan yang sudah ada pada tanggal itu, kunci = siswa_id
            $absen = Kehadiran::whereDate('tanggal', $tanggal)
                ->whereIn('siswa_id', $siswa->pluck('id'))
                ->get()
                ->keyBy('siswa_id');
        }

        return view('kehadiran.create', compact('kelas', 'kelasId', 'tanggal', 'siswa', 'absen'));
    }

    // Simpan kehadiran satu kelas sekaligus
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'     => 'required|exists:kelas,id',
            'tanggal'      => 'required|date',
            'status'       => 'required|array',
            'status.*'     => 'required|in:hadir,izin,sakit,alpa',
            'keterangan'   => 'nullable|array',
            'keterangan.*' => 'nullable|string|max:255',
            'surat'        => 'nullable|array',
            'surat.*'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $tanggal = Carbon::parse($request->tanggal)->toDateString();

        // Hanya siswa yang benar-benar ada di kelas ini yang boleh disimpan
        $idSiswaValid = Siswa::where('kelas_id', $request->kelas_id)->pluck('id')->all();

              foreach ($request->status as $siswaId => $status) {
            if (!in_array((int) $siswaId, $idSiswaValid)) {
                continue;
            }

            // Cari catatan lama pada tanggal itu (whereDate: aman di semua database)
            $lama = Kehadiran::where('siswa_id', $siswaId)
                ->whereDate('tanggal', $tanggal)
                ->first();

            $data = [
                'user_id'    => auth()->id(),
                'status'     => $status,
                'keterangan' => $request->input("keterangan.$siswaId"),
            ];

            // Upload surat: ganti file lama kalau ada file baru
            if ($request->hasFile("surat.$siswaId")) {
                if ($lama && $lama->surat) {
                    Storage::disk('public')->delete($lama->surat);
                }
                $data['surat'] = $request->file("surat.$siswaId")->store('surat-kehadiran', 'public');
            }
            // Atau hapus surat kalau dicentang
            elseif ($request->input("hapus_surat.$siswaId")) {
                if ($lama && $lama->surat) {
                    Storage::disk('public')->delete($lama->surat);
                }
                $data['surat'] = null;
            }

            // Sudah ada -> ubah. Belum ada -> buat baru.
            if ($lama) {
                $lama->update($data);
            } else {
                Kehadiran::create($data + ['siswa_id' => $siswaId, 'tanggal' => $tanggal]);
            }
        }

        return redirect()
            ->route('kehadiran.create', ['kelas_id' => $request->kelas_id, 'tanggal' => $tanggal])
            ->with('success', 'Kehadiran berhasil disimpan.');
    }

    // Hapus satu catatan (beserta file suratnya)
    public function destroy(Kehadiran $kehadiran)
    {
        if ($kehadiran->surat) {
            Storage::disk('public')->delete($kehadiran->surat);
        }

        $kehadiran->delete();

        return redirect()->route('kehadiran.index')->with('success', 'Catatan kehadiran berhasil dihapus.');
    }
}