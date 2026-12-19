<?php

namespace Tests\Feature;

use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotifikasiTest extends TestCase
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

    public function test_admin_mendapat_notifikasi_saat_ada_laporan_baru(): void
    {
        $this->actingAs($this->mahasiswa())
            ->post('/laporan', [
                'judul' => 'Jendela kelas pecah',
                'kategori' => 'Fasilitas Gedung',
                'lokasi' => 'Gedung A, Ruang A101',
                'deskripsi' => 'Kaca jendela pecah di salah satu sisi.',
            ])
            ->assertRedirect(route('laporan.index'));

        $laporan = Laporan::where('judul', 'Jendela kelas pecah')->firstOrFail();

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->admin()->id,
            'laporan_id' => $laporan->id,
            'pesan' => 'Laporan baru: "Jendela kelas pecah" dari Budi Santoso.',
            'dibaca' => false,
        ]);

        // Pelapor sendiri tidak ikut mendapat notifikasi laporan baru
        $this->assertDatabaseMissing('notifikasi', [
            'user_id' => $this->mahasiswa()->id,
        ]);

        // Admin melihat pesan notifikasi dan penanda belum dibaca di navbar
        $this->actingAs($this->admin())
            ->get(route('admin.laporan.index'))
            ->assertOk()
            ->assertSee('Laporan baru: "Jendela kelas pecah" dari Budi Santoso.')
            ->assertSee('notif-belum-dibaca');
    }

    public function test_navbar_menampilkan_lonceng_dan_keterangan_kosong(): void
    {
        $this->actingAs($this->mahasiswa())
            ->get(route('laporan.index'))
            ->assertOk()
            ->assertSee('Notifikasi')
            ->assertSee('Belum ada notifikasi.');
    }

    public function test_pelapor_mendapat_notifikasi_saat_status_dan_tanggapan_diubah(): void
    {
        $laporan = Laporan::findOrFail(1);

        $this->actingAs($this->admin())
            ->patch(route('admin.laporan.update', $laporan), [
                'status' => 'diproses',
                'tanggapan' => 'Teknisi akan mengecek besok pagi.',
            ])
            ->assertRedirect(route('admin.laporan.show', $laporan));

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $laporan->user_id,
            'laporan_id' => $laporan->id,
            'pesan' => 'Status laporan "Lampu ruang kelas A201 mati" menjadi Diproses. Ada tanggapan baru dari Admin Kampus.',
            'dibaca' => false,
        ]);
    }

    public function test_tanggapan_saja_memakai_pesan_tanggapan(): void
    {
        $laporan = Laporan::findOrFail(1);

        $this->actingAs($this->admin())
            ->patch(route('admin.laporan.update', $laporan), [
                'status' => 'menunggu',
                'tanggapan' => 'Mohon tunggu jadwal teknisi.',
            ]);

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $laporan->user_id,
            'laporan_id' => $laporan->id,
            'pesan' => 'Tanggapan laporan "Lampu ruang kelas A201 mati" diperbarui oleh Admin Kampus.',
        ]);
    }

    public function test_status_berubah_tanpa_tanggapan_baru(): void
    {
        $laporan = Laporan::findOrFail(1);

        $this->actingAs($this->admin())
            ->patch(route('admin.laporan.update', $laporan), [
                'status' => 'selesai',
                'tanggapan' => '',
            ]);

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $laporan->user_id,
            'laporan_id' => $laporan->id,
            'pesan' => 'Status laporan "Lampu ruang kelas A201 mati" menjadi Selesai.',
        ]);
    }

    public function test_tidak_ada_notifikasi_kalau_admin_menyimpan_tanpa_perubahan(): void
    {
        // Laporan #1 berstatus menunggu tanpa tanggapan
        $laporan = Laporan::findOrFail(1);

        $this->actingAs($this->admin())
            ->patch(route('admin.laporan.update', $laporan), [
                'status' => 'menunggu',
                'tanggapan' => '',
            ])
            ->assertRedirect(route('admin.laporan.show', $laporan));

        $this->assertDatabaseCount('notifikasi', 0);
    }

    public function test_notifikasi_hanya_bisa_dibuka_pemiliknya(): void
    {
        $laporan = Laporan::findOrFail(1);
        $notif = Notifikasi::create([
            'user_id' => $laporan->user_id,
            'laporan_id' => $laporan->id,
            'pesan' => 'Status laporan diuji.',
        ]);

        $staff = User::where('email', 'staff@kampus.test')->firstOrFail();

        $this->actingAs($staff)
            ->post(route('notifikasi.buka', $notif))
            ->assertForbidden();

        $this->assertFalse($notif->fresh()->dibaca);
    }

    public function test_membuka_notifikasi_menandai_dibaca_dan_ke_laporan(): void
    {
        $laporan = Laporan::findOrFail(1);
        $notif = Notifikasi::create([
            'user_id' => $laporan->user_id,
            'laporan_id' => $laporan->id,
            'pesan' => 'Status laporan diuji.',
        ]);

        $this->actingAs($this->mahasiswa())
            ->post(route('notifikasi.buka', $notif))
            ->assertRedirect(route('laporan.show', $laporan));

        $this->assertTrue($notif->fresh()->dibaca);
    }

    public function test_admin_diarahkan_ke_detail_laporan_admin_saat_membuka_notifikasi(): void
    {
        $laporan = Laporan::findOrFail(1);
        $admin = $this->admin();
        $notif = Notifikasi::create([
            'user_id' => $admin->id,
            'laporan_id' => $laporan->id,
            'pesan' => 'Laporan baru diuji.',
        ]);

        $this->actingAs($admin)
            ->post(route('notifikasi.buka', $notif))
            ->assertRedirect(route('admin.laporan.show', $laporan));

        $this->assertTrue($notif->fresh()->dibaca);
    }

    public function test_notifikasi_ikut_terhapus_saat_laporan_dihapus(): void
    {
        $mahasiswa = $this->mahasiswa();

        $this->actingAs($mahasiswa)
            ->post('/laporan', [
                'judul' => 'Laporan akan dihapus',
                'kategori' => 'Listrik',
                'lokasi' => 'Gedung A',
                'deskripsi' => 'Laporan ini akan dihapus oleh pelapornya.',
            ]);

        $laporan = Laporan::where('judul', 'Laporan akan dihapus')->firstOrFail();
        $this->assertDatabaseCount('notifikasi', 1);

        $this->actingAs($mahasiswa)
            ->delete(route('laporan.destroy', $laporan))
            ->assertRedirect(route('laporan.index'));

        $this->assertDatabaseCount('notifikasi', 0);
    }

    public function test_semua_notifikasi_bisa_ditandai_dibaca(): void
    {
        $laporan = Laporan::findOrFail(1);
        $mahasiswa = $this->mahasiswa();

        Notifikasi::create(['user_id' => $mahasiswa->id, 'laporan_id' => $laporan->id, 'pesan' => 'Notifikasi satu.']);
        Notifikasi::create(['user_id' => $mahasiswa->id, 'laporan_id' => $laporan->id, 'pesan' => 'Notifikasi dua.']);
        $milikAdmin = Notifikasi::create(['user_id' => $this->admin()->id, 'laporan_id' => $laporan->id, 'pesan' => 'Milik admin.']);

        $this->actingAs($mahasiswa)
            ->from(route('laporan.index'))
            ->post(route('notifikasi.bacaSemua'))
            ->assertRedirect(route('laporan.index'))
            ->assertSessionHas('sukses', 'Semua notifikasi ditandai sudah dibaca.');

        $this->assertSame(0, $mahasiswa->notifikasi()->where('dibaca', false)->count());
        $this->assertFalse($milikAdmin->fresh()->dibaca);
    }
}
