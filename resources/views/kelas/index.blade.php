<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Kelas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Pesan sukses (muncul setelah tambah/ubah/hapus) --}}
                @if (session('success'))
                    <div class="mb-4 rounded bg-green-100 text-green-800 px-4 py-2">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
    <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-2">
        {{ session('error') }}
    </div>
@endif

                <div class="mb-4">
                    <a href="{{ route('kelas.create') }}"
                       class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        + Tambah Kelas
                    </a>
                </div>

                {{-- overflow-x-auto supaya tabel bisa digeser di HP --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border">No</th>
                                <th class="px-4 py-2 border">Nama Kelas</th>
                                <th class="px-4 py-2 border">Tingkat</th>
                                <th class="px-4 py-2 border">Tahun Ajaran</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kelas as $item)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $kelas->firstItem() + $loop->index }}</td>
                                    <td class="px-4 py-2 border">{{ $item->nama_kelas }}</td>
                                    <td class="px-4 py-2 border">{{ $item->tingkat }}</td>
                                    <td class="px-4 py-2 border">{{ $item->tahun_ajaran }}</td>
                                    <td class="px-4 py-2 border">
                                        <div class="flex gap-2">
                                            <a href="{{ route('kelas.edit', $item->id) }}"
                                               class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                                                Edit
                                            </a>

                                            <form action="{{ route('kelas.destroy', $item->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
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
                                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                                        Belum ada data kelas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Tombol halaman (pagination) --}}
                <div class="mt-4">
                    {{ $kelas->links() }}
                </div>
                {{-- Form pencarian & filter --}}
<form method="GET" action="{{ route('kelas.index') }}" class="flex flex-wrap items-end gap-3 mb-4">
    <div>
        <label for="q" class="block text-sm text-gray-700">Cari nama kelas</label>
        <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: IPA"
            class="mt-1 border-gray-300 rounded-md shadow-sm text-sm">
    </div>

    <div>
        <label for="tingkat" class="block text-sm text-gray-700">Tingkat</label>
        <select id="tingkat" name="tingkat" class="mt-1 border-gray-300 rounded-md shadow-sm text-sm">
            <option value="">Semua</option>
            @foreach (['X', 'XI', 'XII'] as $t)
                <option value="{{ $t }}" {{ request('tingkat') == $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">Cari</button>
    <a href="{{ route('kelas.index') }}" class="text-gray-600 hover:underline text-sm py-2">Reset</a>
</form>

            </div>
        </div>
    </div>
</x-app-layout>