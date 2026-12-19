<?php

namespace Tests\Feature;

use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@kampus.test')->firstOrFail();
    }

    private function mahasiswa(): User
    {
        return User::where('email', 'mahasiswa@kampus.test')->firstOrFail();
    }

    public function test_login_api_mengembalikan_token_dan_bisa_dipakai_untuk_mengakses_user(): void
    {
        $respons = $this->postJson('/api/login', [
            'email' => 'mahasiswa@kampus.test',
            'password' => 'password',
        ]);

        $respons->assertOk()
            ->assertJsonPath('user.email', 'mahasiswa@kampus.test')
            ->assertJsonStructure(['message', 'token', 'user' => ['id', 'name', 'email', 'role']]);

        $token = $respons->json('token');
        $this->assertNotEmpty($token);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('user.email', 'mahasiswa@kampus.test');
    }

    public function test_login_api_dengan_password_salah_ditolak(): void
    {
        $this->postJson('/api/login', [
            'email' => 'mahasiswa@kampus.test',
            'password' => 'salah',
        ])->assertUnauthorized()
            ->assertJsonPath('message', 'Email atau password yang dimasukkan salah.');
    }

    public function test_logout_api_menghapus_token(): void
    {
        $respons = $this->postJson('/api/login', [
            'email' => 'mahasiswa@kampus.test',
            'password' => 'password',
        ]);

        $token = $respons->json('token');
        $this->assertDatabaseCount('personal_access_tokens', 1);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Berhasil keluar.');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_register_api_membuat_akun_dan_token(): void
    {
        $respons = $this->postJson('/api/register', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@kampus.test',
            'role' => 'mahasiswa',
            'nomor_induk' => '22109999',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $respons->assertCreated()
            ->assertJsonPath('user.email', 'baru@kampus.test')
            ->assertJsonStructure(['message', 'token', 'user']);

        $this->assertDatabaseHas('users', ['email' => 'baru@kampus.test', 'role' => 'mahasiswa']);
        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_register_api_menolak_peran_admin(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Calon Admin',
            'email' => 'calonadmin@kampus.test',
            'role' => 'admin',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['role']);
    }

    public function test_endpoint_terlindungi_menolak_tamu_dengan_json_401(): void
    {
        // Tanpa header Accept pun, /api/... tetap membalas JSON
        $this->get('/api/laporan')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthenticated.');

        $this->getJson('/api/notifikasi')->assertUnauthorized();
        $this->getJson('/api/admin/laporan')->assertUnauthorized();
    }

    public function test_pelapor_bisa_melihat_daftar_dan_detail_laporan_sendiri(): void
    {
        Sanctum::actingAs($this->mahasiswa());

        $this->getJson('/api/laporan')
            ->assertOk()
            ->assertJsonPath('total', 2)
            ->assertJsonFragment(['judul' => 'Lampu ruang kelas A201 mati'])
            ->assertJsonMissing(['judul' => 'AC ruang dosen tidak dingin']);

        // Laporan #1 milik Budi Santoso (mahasiswa)
        $this->getJson('/api/laporan/1')
            ->assertOk()
            ->assertJsonPath('data.judul', 'Lampu ruang kelas A201 mati')
            ->assertJsonPath('data.status', 'menunggu')
            ->assertJsonPath('data.status_label', 'Menunggu');

        // Laporan #2 milik staff -> tidak boleh diakses
        $this->getJson('/api/laporan/2')
            ->assertForbidden()
            ->assertJsonPath('message', 'Kamu tidak boleh mengakses laporan milik orang lain.');
    }

    public function test_pelapor_bisa_membuat_laporan_dengan_foto_dan_admin_dapat_notifikasi(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->mahasiswa());

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $foto = UploadedFile::fake()->createWithContent('rusak.png', $png);

        $respons = $this->withHeader('Accept', 'application/json')
            ->post('/api/laporan', [
                'judul' => 'Jendela kelas pecah',
                'kategori' => 'Fasilitas Gedung',
                'lokasi' => 'Gedung A, Ruang A101',
                'deskripsi' => 'Kaca jendela pecah di salah satu sisi.',
                'foto' => $foto,
            ]);

        $respons->assertCreated()
            ->assertJsonPath('message', 'Laporan berhasil dikirim.')
            ->assertJsonPath('data.judul', 'Jendela kelas pecah')
            ->assertJsonPath('data.status', 'menunggu')
            ->assertJsonPath('data.bisa_diubah', true);

        $laporan = Laporan::where('judul', 'Jendela kelas pecah')->firstOrFail();
        $this->assertNotNull($laporan->foto);
        Storage::disk('public')->assertExists($laporan->foto);

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->admin()->id,
            'laporan_id' => $laporan->id,
            'pesan' => 'Laporan baru: "Jendela kelas pecah" dari Budi Santoso.',
            'dibaca' => false,
        ]);
    }

    public function test_pelapor_bisa_mengubah_dan_menghapus_laporan_yang_masih_menunggu(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->mahasiswa());

        // Laporan #1 milik Budi, status menunggu
        $this->putJson('/api/laporan/1', [
            'judul' => 'Lampu A201 mati total',
            'kategori' => 'Listrik',
            'lokasi' => 'Gedung A, Ruang A201',
            'deskripsi' => 'Semua lampu di ruangan mati.',
        ])->assertOk()
            ->assertJsonPath('message', 'Laporan berhasil diperbarui.')
            ->assertJsonPath('data.judul', 'Lampu A201 mati total');

        $this->assertDatabaseHas('laporan', ['id' => 1, 'judul' => 'Lampu A201 mati total']);

        $this->deleteJson('/api/laporan/1')
            ->assertOk()
            ->assertJsonPath('message', 'Laporan berhasil dihapus.');

        $this->assertDatabaseMissing('laporan', ['id' => 1]);
    }

    public function test_laporan_yang_sudah_ditangani_tidak_bisa_diubah_atau_dihapus_lewat_api(): void
    {
        Sanctum::actingAs($this->mahasiswa());

        // Laporan #4 milik Budi, status ditolak
        $this->putJson('/api/laporan/4', [
            'judul' => 'Coba ubah',
            'kategori' => 'Listrik',
            'lokasi' => 'Gedung C',
            'deskripsi' => 'Tidak boleh berhasil.',
        ])->assertForbidden()
            ->assertJsonPath('message', 'Laporan yang sudah ditangani tidak dapat diubah lagi.');

        $this->deleteJson('/api/laporan/4')
            ->assertForbidden()
            ->assertJsonPath('message', 'Laporan yang sudah ditangani tidak dapat dihapus.');
    }

    public function test_validasi_api_mengembalikan_422(): void
    {
        Sanctum::actingAs($this->mahasiswa());

        $this->postJson('/api/laporan', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['judul', 'kategori', 'lokasi', 'deskripsi']);
    }

    public function test_notifikasi_api_bisa_dilihat_dibaca_dan_ditandai_semua(): void
    {
        $mahasiswa = $this->mahasiswa();
        $admin = $this->admin();
        Sanctum::actingAs($mahasiswa);

        $notif1 = Notifikasi::create(['user_id' => $mahasiswa->id, 'laporan_id' => 1, 'pesan' => 'Notifikasi satu.']);
        $notif2 = Notifikasi::create(['user_id' => $mahasiswa->id, 'laporan_id' => 1, 'pesan' => 'Notifikasi dua.']);
        $milikAdmin = Notifikasi::create(['user_id' => $admin->id, 'laporan_id' => 1, 'pesan' => 'Milik admin.']);

        $this->getJson('/api/notifikasi')
            ->assertOk()
            ->assertJsonPath('jumlah_belum_dibaca', 2)
            ->assertJsonCount(2, 'data');

        $this->postJson('/api/notifikasi/'.$notif1->id.'/baca')
            ->assertOk()
            ->assertJsonPath('data.dibaca', true);

        $this->assertTrue($notif1->fresh()->dibaca);

        // Tidak boleh membaca notifikasi milik admin
        $this->postJson('/api/notifikasi/'.$milikAdmin->id.'/baca')
            ->assertForbidden();

        $this->postJson('/api/notifikasi/baca-semua')
            ->assertOk()
            ->assertJsonPath('jumlah_belum_dibaca', 0);

        $this->assertTrue($notif2->fresh()->dibaca);
        $this->assertFalse($milikAdmin->fresh()->dibaca);
    }

    public function test_admin_api_bisa_melihat_semua_laporan_dengan_filter_dan_pencarian(): void
    {
        Sanctum::actingAs($this->admin());

        $this->getJson('/api/admin/laporan')
            ->assertOk()
            ->assertJsonPath('total', 5)
            ->assertJsonFragment(['judul' => 'AC ruang dosen tidak dingin']);

        $this->getJson('/api/admin/laporan?status=selesai')
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonFragment(['judul' => 'Keran toilet barat bocor'])
            ->assertJsonMissing(['judul' => 'Lampu ruang kelas A201 mati']);

        $this->getJson('/api/admin/laporan?cari=Budi')
            ->assertOk()
            ->assertJsonFragment(['judul' => 'Lampu ruang kelas A201 mati'])
            ->assertJsonMissing(['judul' => 'AC ruang dosen tidak dingin']);

        $this->getJson('/api/admin/laporan/1')
            ->assertOk()
            ->assertJsonPath('data.pelapor.name', 'Budi Santoso');

        $this->getJson('/api/admin/pengguna')
            ->assertOk()
            ->assertJsonPath('total', 4)
            ->assertJsonFragment(['name' => 'Budi Santoso', 'jumlah_laporan' => 2]);
    }

    public function test_admin_api_bisa_mengubah_status_dan_pelapor_dapat_notifikasi(): void
    {
        $laporan = Laporan::findOrFail(1);
        Sanctum::actingAs($this->admin());

        $this->patchJson('/api/admin/laporan/1', [
            'status' => 'diproses',
            'tanggapan' => 'Teknisi akan mengecek besok pagi.',
        ])->assertOk()
            ->assertJsonPath('data.status', 'diproses')
            ->assertJsonPath('data.status_label', 'Diproses');

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $laporan->user_id,
            'laporan_id' => 1,
            'pesan' => 'Status laporan "Lampu ruang kelas A201 mati" menjadi Diproses. Ada tanggapan baru dari Admin Kampus.',
            'dibaca' => false,
        ]);

        // Simpan lagi tanpa perubahan -> tidak ada notifikasi baru
        $this->patchJson('/api/admin/laporan/1', [
            'status' => 'diproses',
            'tanggapan' => 'Teknisi akan mengecek besok pagi.',
        ])->assertOk();

        $this->assertDatabaseCount('notifikasi', 1);
    }

    public function test_pelapor_biasa_tidak_bisa_mengakses_endpoint_admin(): void
    {
        Sanctum::actingAs($this->mahasiswa());

        $this->getJson('/api/admin/laporan')->assertForbidden();
        $this->getJson('/api/admin/pengguna')->assertForbidden();
        $this->patchJson('/api/admin/laporan/1', ['status' => 'selesai'])->assertForbidden();
    }
}
