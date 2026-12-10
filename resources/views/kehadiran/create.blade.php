<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Input Kehadiran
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

                @if ($errors->any())
                    <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-2">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM 1: pilih kelas dan tanggal (method GET) --}}
                <form method="GET" action="{{ route('kehadiran.create') }}" class="flex flex-wrap items-end gap-4 mb-6">
                    <div>
                        <x-input-label for="kelas_id" value="Kelas" />
                        <select id="kelas_id" name="kelas_id" required
                            class="mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="tanggal" value="Tanggal" />
                        <input id="tanggal" name="tanggal" type="date" value="{{ $tanggal }}" required
                            class="mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Tampilkan Siswa
                    </button>

                    <a href="{{ route('kehadiran.index') }}" class="text-gray-600 hover:underline py-2">
                        Lihat Riwayat
                    </a>
                </form>

                {{-- FORM 2: daftar siswa + status (method POST) --}}
                @if ($kelasId)
                    @if ($siswa->isEmpty())
                        <p class="text-gray-500">Belum ada siswa di kelas ini. Tambahkan siswa dulu di menu Siswa.</p>
                    @else
                        <form method="POST" action="{{ route('kehadiran.store') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
                            <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                            <div class="flex items-center justify-between mb-3">
                                <p class="text-gray-700">
                                    Tanggal: <strong>{{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</strong>
                                    &middot; {{ $siswa->count() }} siswa
                                </p>
                                <button type="button" id="btn-hadir-semua"
                                    class="bg-gray-200 text-gray-800 px-3 py-1 rounded hover:bg-gray-300 text-sm">
                                    Tandai semua Hadir
                                </button>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left border">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 border">No</th>
                                            <th class="px-4 py-2 border">NIS</th>
                                            <th class="px-4 py-2 border">Nama</th>
                                            <th class="px-4 py-2 border">Status</th>
                                            <th class="px-4 py-2 border">Keterangan</th>
                                            <th class="px-4 py-2 border">Surat Izin/Sakit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($siswa as $s)
                                            @php $data = $absen->get($s->id); @endphp
                                            <tr>
                                                <td class="px-4 py-2 border">{{ $loop->iteration }}</td>
                                                <td class="px-4 py-2 border">{{ $s->nis }}</td>
                                                <td class="px-4 py-2 border">{{ $s->nama }}</td>
                                                <td class="px-4 py-2 border">
                                                    <div class="flex gap-3">
                                                        @foreach (['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'] as $nilai => $label)
                                                            <label class="flex items-center gap-1 text-sm">
                                                                <input type="radio" name="status[{{ $s->id }}]" value="{{ $nilai }}"
                                                                    {{ old('status.' . $s->id, $data?->status ?? 'hadir') == $nilai ? 'checked' : '' }}>
                                                                {{ $label }}
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td class="px-4 py-2 border">
                                                    <input type="text" name="keterangan[{{ $s->id }}]" maxlength="255"
                                                        value="{{ old('keterangan.' . $s->id, $data?->keterangan) }}"
                                                        class="w-full border-gray-300 rounded-md text-sm">
                                                </td>
                                                <td class="px-4 py-2 border">
                                                    @if ($data?->surat)
                                                        <a href="{{ asset('storage/' . $data->surat) }}" target="_blank"
                                                           class="text-blue-600 hover:underline text-sm">Lihat surat</a>
                                                        <label class="flex items-center gap-1 text-xs text-gray-600">
                                                            <input type="checkbox" name="hapus_surat[{{ $s->id }}]" value="1">
                                                            Hapus surat
                                                        </label>
                                                    @endif
                                                    <input type="file" name="surat[{{ $s->id }}]" accept=".jpg,.jpeg,.png,.pdf"
                                                        class="block w-full text-xs text-gray-700 mt-1">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                <x-primary-button>Simpan Kehadiran</x-primary-button>
                            </div>
                        </form>

                        <script>
                            // Tombol "Tandai semua Hadir": pilih radio bernilai "hadir" di semua baris
                            document.getElementById('btn-hadir-semua').addEventListener('click', function () {
                                document.querySelectorAll('input[type="radio"][value="hadir"]').forEach(function (radio) {
                                    radio.checked = true;
                                });
                            });
                        </script>
                    @endif
                @else
                    <p class="text-gray-500">Pilih kelas dan tanggal, lalu klik <strong>Tampilkan Siswa</strong>.</p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>