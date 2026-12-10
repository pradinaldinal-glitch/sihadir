<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Riwayat Kehadiran
        </h2>
    </x-slot>

    @php
        $warna = [
            'hadir' => 'bg-green-100 text-green-800',
            'izin'  => 'bg-blue-100 text-blue-800',
            'sakit' => 'bg-yellow-100 text-yellow-800',
            'alpa'  => 'bg-red-100 text-red-800',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 rounded bg-green-100 text-green-800 px-4 py-2">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-4">
                    <a href="{{ route('kehadiran.create') }}"
                       class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        + Input Kehadiran
                    </a>{{-- Form pencarian & filter --}}
<form method="GET" action="{{ route('kehadiran.index') }}" class="flex flex-wrap items-end gap-3 mb-4">
    <div>
        <label for="q" class="block text-sm text-gray-700">Cari nama / NIS</label>
        <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Nama atau NIS siswa"
            class="mt-1 border-gray-300 rounded-md shadow-sm text-sm">
    </div>

    <div>
        <label for="kelas_id" class="block text-sm text-gray-700">Kelas</label>
        <select id="kelas_id" name="kelas_id" class="mt-1 border-gray-300 rounded-md shadow-sm text-sm">
            <option value="">Semua kelas</option>
            @foreach ($daftarKelas as $k)
                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="status" class="block text-sm text-gray-700">Status</label>
        <select id="status" name="status" class="mt-1 border-gray-300 rounded-md shadow-sm text-sm">
            <option value="">Semua</option>
            @foreach (['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'] as $nilai => $label)
                <option value="{{ $nilai }}" {{ request('status') == $nilai ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="dari" class="block text-sm text-gray-700">Dari tanggal</label>
        <input id="dari" type="date" name="dari" value="{{ request('dari') }}"
            class="mt-1 border-gray-300 rounded-md shadow-sm text-sm">
    </div>

    <div>
        <label for="sampai" class="block text-sm text-gray-700">Sampai tanggal</label>
        <input id="sampai" type="date" name="sampai" value="{{ request('sampai') }}"
            class="mt-1 border-gray-300 rounded-md shadow-sm text-sm">
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">Cari</button>
    <a href="{{ route('kehadiran.index') }}" class="text-gray-600 hover:underline text-sm py-2">Reset</a>
</form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border">No</th>
                                <th class="px-4 py-2 border">Tanggal</th>
                                <th class="px-4 py-2 border">NIS</th>
                                <th class="px-4 py-2 border">Nama</th>
                                <th class="px-4 py-2 border">Kelas</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Keterangan</th>
                                <th class="px-4 py-2 border">Surat</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kehadiran as $item)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $kehadiran->firstItem() + $loop->index }}</td>
                                    <td class="px-4 py-2 border">{{ $item->tanggal->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2 border">{{ $item->siswa->nis ?? '-' }}</td>
                                    <td class="px-4 py-2 border">{{ $item->siswa->nama ?? '-' }}</td>
                                    <td class="px-4 py-2 border">{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                                    <td class="px-4 py-2 border">
                                        <span class="px-2 py-1 rounded text-sm {{ $warna[$item->status] ?? '' }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 border">{{ $item->keterangan ?? '-' }}</td>
                                    <td class="px-4 py-2 border">
                                        @if ($item->surat)
                                            <a href="{{ asset('storage/' . $item->surat) }}" target="_blank"
                                               class="text-blue-600 hover:underline">Lihat</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 border">
                                        <form action="{{ route('kehadiran.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-4 text-center text-gray-500">
                                        Belum ada data kehadiran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $kehadiran->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>