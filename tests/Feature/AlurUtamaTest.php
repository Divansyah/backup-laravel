<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlurUtamaTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_beranda_bisa_dibuka(): void
    {
        $this->get('/')->assertOk()->assertSee('SILAPOR');
    }

    public function test_tamu_yang_membuka_halaman_khusus_diarahkan_ke_login(): void
    {
        $this->get('/laporan')->assertRedirect('/login');
        $this->get('/admin/laporan')->assertRedirect('/login');
    }

    public function test_login_mengarahkan_pengguna_sesuai_perannya(): void
    {
        $this->seed();

        $this->post('/login', [
            'email' => 'mahasiswa@kampus.test',
            'password' => 'password',
        ])->assertRedirect(route('laporan.index'));

        $this->post('/logout');

        $this->post('/login', [
            'email' => 'admin@kampus.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.laporan.index'));
    }
}
