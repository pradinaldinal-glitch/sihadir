<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
       // Daftar siswa + pencarian + filter kelas & jenis kelamin
    public function index(Request $request)
    {
        $siswa = Siswa::with('kelas')
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($w) use ($cari) {
                    $w->where('nama', 'like', "%{$cari}%")
                      ->orWhere('nis', 'like', "%{$cari}%");
                });
            })
            ->when($request->kelas_id, function ($query, $kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->when($request->jenis_kelamin, function ($query, $jk) {
                $query->where('jenis_kelamin', $jk);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $daftarKelas = Kelas::orderBy('nama_kelas')->get();

        return view('siswa.index', compact('siswa', 'daftarKelas'));
    }

    // Menampilkan form tambah siswa
    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        return view('siswa.create', compact('kelas'));
    }

    // Menyimpan siswa baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'kelas_id'      => 'required|exists:kelas,id',
            'nis'           => 'required|string|max:20|unique:siswa,nis',
            'nama'          => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'nullable|string',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Kalau ada file foto, simpan ke storage/app/public/foto-siswa
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-siswa', 'public');
        }

        Siswa::create($data);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    // Halaman detail tidak dipakai, kembalikan ke daftar
    public function show(Siswa $siswa)
    {
        return redirect()->route('siswa.index');
    }

    // Menampilkan form edit
    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    // Menyimpan perubahan siswa
    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'kelas_id'      => 'required|exists:kelas,id',
            'nis'           => ['required', 'string', 'max:20', Rule::unique('siswa', 'nis')->ignore($siswa->id)],
            'nama'          => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'nullable|string',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Kasus 1: upload foto baru -> hapus foto lama, simpan yang baru
        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-siswa', 'public');
        }
        // Kasus 2: centang "hapus foto" -> hapus file dan kosongkan kolom
        elseif ($request->boolean('hapus_foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = null;
        }

        $siswa->update($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diubah.');
    }

    // Menghapus siswa (beserta file fotonya)
    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }

        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }
}