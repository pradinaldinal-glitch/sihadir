{{-- Form bersama untuk Tambah & Edit Kelas --}}

<div class="mb-4">
    <x-input-label for="nama_kelas" value="Nama Kelas" />
    <x-text-input id="nama_kelas" name="nama_kelas" type="text"
        class="mt-1 block w-full"
        :value="old('nama_kelas', $kelas->nama_kelas ?? '')"
        placeholder="Contoh: X IPA 1" required autofocus />
    <x-input-error :messages="$errors->get('nama_kelas')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="tingkat" value="Tingkat" />
    <select id="tingkat" name="tingkat" required
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <option value="">-- Pilih Tingkat --</option>
        @foreach (['X', 'XI', 'XII'] as $t)
            <option value="{{ $t }}"
                {{ old('tingkat', $kelas->tingkat ?? '') == $t ? 'selected' : '' }}>
                {{ $t }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('tingkat')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="tahun_ajaran" value="Tahun Ajaran" />
    <x-text-input id="tahun_ajaran" name="tahun_ajaran" type="text"
        class="mt-1 block w-full"
        :value="old('tahun_ajaran', $kelas->tahun_ajaran ?? '')"
        placeholder="Contoh: 2026/2027" maxlength="9" required />
    <x-input-error :messages="$errors->get('tahun_ajaran')" class="mt-2" />
</div>

<div class="flex items-center gap-3">
    <x-primary-button>Simpan</x-primary-button>
    <a href="{{ route('kelas.index') }}" class="text-gray-600 hover:underline">Batal</a>
</div>