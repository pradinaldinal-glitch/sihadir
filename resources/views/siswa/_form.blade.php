{{-- Form bersama untuk Tambah & Edit Siswa --}}

<div class="mb-4">
    <x-input-label for="kelas_id" value="Kelas" />
    <select id="kelas_id" name="kelas_id" required
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <option value="">-- Pilih Kelas --</option>
        @foreach ($kelas as $k)
            <option value="{{ $k->id }}"
                {{ old('kelas_id', $siswa->kelas_id ?? '') == $k->id ? 'selected' : '' }}>
                {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('kelas_id')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="nis" value="NIS" />
    <x-text-input id="nis" name="nis" type="text" class="mt-1 block w-full"
        :value="old('nis', $siswa->nis ?? '')" placeholder="Contoh: 2026001" maxlength="20" required />
    <x-input-error :messages="$errors->get('nis')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="nama" value="Nama Lengkap" />
    <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full"
        :value="old('nama', $siswa->nama ?? '')" placeholder="Nama siswa" maxlength="100" required />
    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="jenis_kelamin" value="Jenis Kelamin" />
    <select id="jenis_kelamin" name="jenis_kelamin" required
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <option value="">-- Pilih --</option>
        <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
        <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
    </select>
    <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="alamat" value="Alamat (opsional)" />
    <textarea id="alamat" name="alamat" rows="3"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="foto" value="Foto Siswa (opsional, JPG/PNG, maks 2 MB)" />

    {{-- Kalau sedang edit dan siswa sudah punya foto, tampilkan fotonya --}}
    @if (!empty($siswa->foto))
        <div class="mt-2 mb-2">
            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto {{ $siswa->nama }}"
                class="h-32 w-32 object-cover rounded border">
            <label class="mt-2 flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="hapus_foto" value="1">
                Hapus foto ini
            </label>
        </div>
    @endif

    <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png"
        class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md">
    <x-input-error :messages="$errors->get('foto')" class="mt-2" />
</div>

<div class="flex items-center gap-3">
    <x-primary-button>Simpan</x-primary-button>
    <a href="{{ route('siswa.index') }}" class="text-gray-600 hover:underline">Batal</a>
</div>