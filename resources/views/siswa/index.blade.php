<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Siswa
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 rounded bg-green-100 text-green-800 px-4 py-2">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-4">
                    <a href="{{ route('siswa.create') }}"
                       class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        + Tambah Siswa
                    </a>{{-- Form pencarian & filter --}}
<form method="GET" action="{{ route('siswa.index') }}" class="flex flex-wrap items-end gap-3 mb-4">
    <div>
        <label for="q" class="block text-sm text-gray-700">Cari nama / NIS</label>
        <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Ketik nama atau NIS"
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
        <label for="jenis_kelamin" class="block text-sm text-gray-700">Jenis kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin" class="mt-1 border-gray-300 rounded-md shadow-sm text-sm">
            <option value="">Semua</option>
            <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">Cari</button>
    <a href="{{ route('siswa.index') }}" class="text-gray-600 hover:underline text-sm py-2">Reset</a>
</form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border">No</th>
                                <th class="px-4 py-2 border">Foto</th>
                                <th class="px-4 py-2 border">NIS</th>
                                <th class="px-4 py-2 border">Nama</th>
                                <th class="px-4 py-2 border">Kelas</th>
                                <th class="px-4 py-2 border">L/P</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($siswa as $item)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $siswa->firstItem() + $loop->index }}</td>
                                    <td class="px-4 py-2 border">
                                        @if ($item->foto)
                                            <img src="{{ asset('storage/' . $item->foto) }}"
                                                 alt="Foto {{ $item->nama }}"
                                                 class="h-12 w-12 object-cover rounded-full">
                                        @else
                                            <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs">
                                                -
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 border">{{ $item->nis }}</td>
                                    <td class="px-4 py-2 border">{{ $item->nama }}</td>
                                    <td class="px-4 py-2 border">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                                    <td class="px-4 py-2 border">{{ $item->jenis_kelamin }}</td>
                                    <td class="px-4 py-2 border">
                                        <div class="flex gap-2">
                                            <a href="{{ route('siswa.edit', $item->id) }}"
                                               class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                                Edit
                                            </a>
                                            <form action="{{ route('siswa.destroy', $item->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                                        Belum ada data siswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $siswa->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>