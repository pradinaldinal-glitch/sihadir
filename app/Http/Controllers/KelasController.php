<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::latest()->paginate(10);
        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('kelas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kelas'   => 'required|string|max:50',
            'tingkat'      => 'required|string|max:10',
            'tahun_ajaran' => 'required|string|max:9',
        ]);

        $data['user_id'] = auth()->id();

        Kelas::create($data);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function show(Kelas $kelas)
    {
        return redirect()->route('kelas.index');
    }

    public function edit(Kelas $kelas)
    {
        return view('kelas.edit', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'nama_kelas'   => 'required|string|max:50',
            'tingkat'      => 'required|string|max:10',
            'tahun_ajaran' => 'required|string|max:9',
        ]);

        $kelas->update($data);

        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil diubah.');
    }

 public function destroy(Kelas $kelas)
{
    // Tolak penghapusan kalau kelas masih punya siswa
    if ($kelas->siswa()->exists()) {
        return redirect()->route('kelas.index')
            ->with('error', 'Kelas tidak bisa dihapus karena masih memiliki siswa.');
    }

    $kelas->delete();

    return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus.');
}
}