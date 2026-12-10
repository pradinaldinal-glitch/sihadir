<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Kehadiran
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Form pilih kelas, bulan, tahun --}}
                <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-end gap-3 mb-6">
                    <div>
                        <label for="kelas_id" class="block text-sm text-gray-700">Kelas</label>
                        <select id="kelas_id" name="kelas_id" required
                            class="mt-1 border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($daftarKelas as $k)
                                <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="bulan" class="block text-sm text-gray-700">Bulan</label>
                        <select id="bulan" name="bulan" class="mt-1 border-gray-300 rounded-md shadow-sm text-sm">
                            @foreach ($namaBulan as $angka => $nama)
                                <option value="{{ $angka }}" {{ $bulan == $angka ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tahun" class="block text-sm text-gray-700">Tahun</label>
                        <input id="tahun" name="tahun" type="number" min="2000" max="2100" value="{{ $tahun }}"
                            class="mt-1 w-28 border-gray-300 rounded-md shadow-sm text-sm">
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                        Tampilkan
                    </button>
                </form>

                @if ($kelas)
                    <div class="flex flex-wrap items-center justify-between mb-3 gap-2">
                        <p class="text-gray-700">
                            Kelas <strong>{{ $kelas->nama_kelas }}</strong> &middot;
                            {{ $namaBulan[$bulan] }} {{ $tahun }}
                        </p>

                        @if ($rekap->isNotEmpty())
                            <a href="{{ route('laporan.pdf', ['kelas_id' => $kelas->id, 'bulan' => $bulan, 'tahun' => $tahun]) }}"
                               class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 text-sm">
                                Unduh PDF
                            </a>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left border">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 border">No</th>
                                    <th class="px-4 py-2 border">NIS</th>
                                    <th class="px-4 py-2 border">Nama</th>
                                    <th class="px-4 py-2 border text-center">Hadir</th>
                                    <th class="px-4 py-2 border text-center">Izin</th>
                                    <th class="px-4 py-2 border text-center">Sakit</th>
                                    <th class="px-4 py-2 border text-center">Alpa</th>
                                    <th class="px-4 py-2 border text-center">% Hadir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rekap as $s)
                                    <tr>
                                        <td class="px-4 py-2 border">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-2 border">{{ $s->nis }}</td>
                                        <td class="px-4 py-2 border">{{ $s->nama }}</td>
                                        <td class="px-4 py-2 border text-center">{{ $s->hadir }}</td>
                                        <td class="px-4 py-2 border text-center">{{ $s->izin }}</td>
                                        <td class="px-4 py-2 border text-center">{{ $s->sakit }}</td>
                                        <td class="px-4 py-2 border text-center">{{ $s->alpa }}</td>
                                        <td class="px-4 py-2 border text-center">{{ $s->persen }}%</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-4 text-center text-gray-500">
                                            Belum ada siswa di kelas ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500">Pilih kelas, bulan, dan tahun, lalu klik <strong>Tampilkan</strong>.</p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>