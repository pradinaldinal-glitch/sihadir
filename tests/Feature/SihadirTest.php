<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SihadirTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Di tes, kita tidak butuh file CSS/JS hasil Vite
        $this->withoutVite();
    }

    // ---------- Fungsi bantu untuk membuat data contoh ----------

    private function buatKelas(User $user, string $nama = 'X IPA 1'): Kelas
    {
        return Kelas::create([
            'user_id'      => $user->id,
            'nama_kelas'   => $nama,
            'tingkat'      => 'X',
            'tahun_ajaran' => '2026/2027',
        ]);
    }

    private function buatSiswa(Kelas $kelas, string $nis = '1001'): Siswa
    {
        return Siswa::create([
            'kelas_id'      => $kelas->id,
            'nis'           => $nis,
            'nama'          => 'Budi',
            'jenis_kelamin' => 'L',
        ]);
    }

    // ---------- Tes middleware ----------

    public function test_tamu_dialihkan_ke_login(): void
    {
        foreach (['/dashboard', '/kelas', '/siswa', '/kehadiran', '/laporan'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_dashboard_bisa_dibuka_setelah_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    // ---------- Tes CRUD Kelas ----------

    public function test_tambah_kelas_berhasil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/kelas', [
            'nama_kelas'   => 'X IPA 1',
            'tingkat'      => 'X',
            'tahun_ajaran' => '2026/2027',
        ])->assertRedirect(route('kelas.index'));

        $this->assertDatabaseHas('kelas', ['nama_kelas' => 'X IPA 1', 'user_id' => $user->id]);
    }

    public function test_tambah_kelas_kosong_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/kelas', [])
            ->assertSessionHasErrors(['nama_kelas', 'tingkat', 'tahun_ajaran']);
    }

    public function test_kelas_yang_punya_siswa_tidak_bisa_dihapus(): void
    {
        $user  = User::factory()->create();
        $kelas = $this->buatKelas($user);
        $this->buatSiswa($kelas);

        $this->actingAs($user)->delete(route('kelas.destroy', $kelas))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kelas', ['id' => $kelas->id]);
    }

    // ---------- Tes CRUD Siswa dan upload ----------

    public function test_nis_tidak_boleh_kembar(): void
    {
        $user  = User::factory()->create();
        $kelas = $this->buatKelas($user);
        $this->buatSiswa($kelas, '1001');

        $this->actingAs($user)->post('/siswa', [
            'kelas_id'      => $kelas->id,
            'nis'           => '1001',
            'nama'          => 'Siti',
            'jenis_kelamin' => 'P',
        ])->assertSessionHasErrors('nis');
    }

    public function test_upload_dan_hapus_foto_siswa(): void
    {
        Storage::fake('public');

        $user  = User::factory()->create();
        $kelas = $this->buatKelas($user);

        $this->actingAs($user)->post('/siswa', [
            'kelas_id'      => $kelas->id,
            'nis'           => '2001',
            'nama'          => 'Ani',
            'jenis_kelamin' => 'P',
            'foto'          => UploadedFile::fake()->image('foto.jpg'),
        ])->assertRedirect(route('siswa.index'));

        $siswa = Siswa::where('nis', '2001')->firstOrFail();
        Storage::disk('public')->assertExists($siswa->foto);

        // Hapus siswa -> file fotonya ikut hilang
        $this->actingAs($user)->delete(route('siswa.destroy', $siswa));
        Storage::disk('public')->assertMissing($siswa->foto);
    }

    public function test_file_bukan_gambar_ditolak(): void
    {
        Storage::fake('public');

        $user  = User::factory()->create();
        $kelas = $this->buatKelas($user);

        $this->actingAs($user)->post('/siswa', [
            'kelas_id'      => $kelas->id,
            'nis'           => '3001',
            'nama'          => 'Dedi',
            'jenis_kelamin' => 'L',
            'foto'          => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('foto');
    }

    // ---------- Tes Kehadiran ----------

    public function test_kehadiran_dua_kali_di_hari_sama_tidak_ganda(): void
    {
        $user  = User::factory()->create();
        $kelas = $this->buatKelas($user);
        $siswa = $this->buatSiswa($kelas);

         $kirim = fn (string $status) => $this->actingAs($user)->post('/kehadiran', [
    'kelas_id' => $kelas->id,
    'tanggal'  => '2026-12-10',
    'status'   => [$siswa->id => $status],
])->assertSessionDoesntHaveErrors();

        $kirim('hadir');
        $kirim('sakit');

        $this->assertDatabaseCount('kehadiran', 1);
        $this->assertDatabaseHas('kehadiran', ['siswa_id' => $siswa->id, 'status' => 'sakit']);
    }

    // ---------- Tes Laporan PDF ----------

    public function test_laporan_pdf_bisa_diunduh(): void
    {
        $user  = User::factory()->create();
        $kelas = $this->buatKelas($user);
        $this->buatSiswa($kelas);

        $response = $this->actingAs($user)->get(route('laporan.pdf', [
            'kelas_id' => $kelas->id,
            'bulan'    => 12,
            'tahun'    => 2026,
        ]));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }
}