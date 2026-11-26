<?php

namespace Tests\Feature;

use App\Models\Reservasi;
use App\Models\Ruangan;
use App\Models\TipeRuangan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlurReservasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();
        $this->travelTo(Carbon::parse('2030-06-20 10:00:00', 'Asia/Jakarta'));
    }

    public function test_pengunjung_bisa_melihat_katalog_dan_mengecek_ruangan(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Reservasi Ruangan');
        $this->get(route('katalog'))->assertOk()->assertSeeInOrder([
            'Duo Booth', 'Co-op Room', 'Co-op Plus', 'Squad Room', 'Next-Gen Lounge', 'Cinema Lounge', 'Boss Level VR',
        ]);
        $this->get(route('katalog.tersedia', $this->jadwal()))->assertOk()->assertSee('SQ-01')->assertSee('SQ-02');
        $this->get($this->konfirmasi())->assertRedirect(route('login'));
        $this->post(route('reservasi.store', $this->ruangan()), $this->dataPemesanan())->assertRedirect(route('login'));
        $this->assertDatabaseCount('reservasi', 0);
    }

    public function test_katalog_langsung_menampilkan_slot_hari_ini_yang_bisa_dipilih(): void
    {
        $urlSlot = $this->konfirmasi('10:30', durasi: 1);

        $this->get(route('katalog'))->assertOk()
            ->assertSee('Jadwal ruangan')->assertSee('Hari ini')->assertSee('Besok')
            ->assertSee('Pilih SQ-01, 10:30–11:30 WIB')->assertSee($urlSlot)
            ->assertDontSee('id="slot-1000"', false)->assertDontSee('name="jam_mulai"', false);
        $this->get($urlSlot)->assertRedirect(route('login'));
    }

    public function test_jadwal_memperhitungkan_bentrok_lintas_hari_dan_filter_tipe(): void
    {
        $ruangan = $this->ruangan();
        $this->actingAs(User::factory()->create());
        $this->post(route('reservasi.store', $ruangan), $this->dataPemesanan('23:30'))->assertSessionHasNoErrors();
        $urlJadwal = route('katalog', ['tanggal' => '2030-06-21', 'durasi' => 2, 'tipe_ruangan_id' => $ruangan->tipe_ruangan_id]);

        $this->get($urlJadwal)->assertOk()
            ->assertDontSee('DB-01')
            ->assertDontSee('Pilih SQ-01, 00:00–02:00 WIB')
            ->assertSee('Pilih SQ-02, 00:00–02:00 WIB')
            ->assertSee('Pilih SQ-01, 01:30–03:30 WIB');

        $this->patch(route('reservasi.batalkan', Reservasi::sole()))->assertSessionHasNoErrors();
        $this->get($urlJadwal)->assertOk()->assertSee('Pilih SQ-01, 00:00–02:00 WIB');
    }

    public function test_registrasi_selalu_membuat_pelanggan_dan_melanjutkan_ke_konfirmasi(): void
    {
        $konfirmasi = $this->konfirmasi();
        $this->get($konfirmasi)->assertRedirect(route('login'));
        $this->get(route('register'))->assertOk()->assertSee('Buat akun');

        $pendaftaran = $this->post(route('register'), [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@rental.test',
            'password' => 'SandiDemo123!',
            'password_confirmation' => 'SandiDemo123!',
            'role' => 'admin',
        ])->assertRedirectContains('/reservasi/konfirmasi/');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'baru@rental.test', 'role' => 'pelanggan']);
        $this->get($pendaftaran->headers->get('Location'))->assertOk()->assertSee('SQ-01')->assertSee('15:00–17:00 WIB');
        $this->get(route('admin.reservasi.index'))->assertForbidden();
        $this->get(route('admin.tipe-ruangan.index'))->assertForbidden();
        $this->post(route('admin.ruangan.store'), [])->assertForbidden();
    }

    public function test_login_demo_melanjutkan_ke_konfirmasi_dan_logout_mengakhiri_sesi(): void
    {
        $konfirmasi = $this->konfirmasi();
        $this->get($konfirmasi)->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();

        $login = $this->post(route('login'), ['email' => 'pelanggan@rental.test', 'password' => 'DemoPS123!'])
            ->assertRedirectContains('/reservasi/konfirmasi/');
        $this->get($login->headers->get('Location'))->assertOk()->assertSee('SQ-01')->assertSee('15:00–17:00 WIB');

        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
        $this->get(route('reservasi.index'))->assertRedirect(route('login'));
    }

    public function test_squad_room_dua_jam_tersimpan_dengan_tarif_dari_database(): void
    {
        $this->actingAs($pelanggan = User::factory()->create());
        $this->get($this->konfirmasi())->assertOk()->assertSee('SQ-01')->assertSee('15:00–17:00 WIB')
            ->assertSee('Rp28.000')->assertSee('Rp56.000');

        $response = $this->post(route('reservasi.store', $this->ruangan()), [
            ...$this->dataPemesanan(),
            'selesai' => '2030-06-20 23:00:00',
            'total_harga' => 1,
            'pelanggan_id' => 1,
            'status' => 'dibatalkan',
        ]);

        $reservasi = Reservasi::sole();
        $response->assertRedirect(route('reservasi.show', $reservasi));
        $this->assertDatabaseHas('reservasi', [
            'id' => $reservasi->id,
            'pelanggan_id' => $pelanggan->id,
            'ruangan_id' => $this->ruangan()->id,
            'mulai' => '2030-06-20 15:00:00',
            'selesai' => '2030-06-20 17:00:00',
            'harga_per_jam' => 28000,
            'total_harga' => 56000,
            'status' => 'dipesan',
        ]);
        $this->get(route('reservasi.index'))->assertOk()->assertSee('SQ-01');
        $this->get(route('reservasi.show', $reservasi))->assertOk()->assertSee('Rp56.000');
    }

    public function test_slot_bentrok_ditolak_tetapi_slot_bersambung_dan_ruangan_lain_diterima(): void
    {
        $this->actingAs(User::factory()->create());
        $urlSimpan = route('reservasi.store', $this->ruangan());
        $tersedia = route('katalog.tersedia', $this->jadwal('16:00'));

        // Kedua halaman konfirmasi sempat dibuka sebelum salah satu pemesanan disimpan.
        $this->get($this->konfirmasi())->assertOk();
        $this->get($this->konfirmasi('16:00'))->assertOk();

        $this->post($urlSimpan, $this->dataPemesanan())->assertRedirect();
        $this->get($tersedia)->assertOk()->assertDontSee('SQ-01')->assertSee('SQ-02');
        $papan = route('katalog', ['tanggal' => $this->jadwal()['tanggal'], 'durasi' => 2]);
        $this->get($papan)->assertOk()
            ->assertSee('Terisi')
            ->assertDontSee('Pilih SQ-01, 14:00–16:00 WIB')
            ->assertDontSee('Pilih SQ-01, 16:00–18:00 WIB')
            ->assertSee('Pilih SQ-01, 17:00–19:00 WIB')
            ->assertSee('Pilih SQ-02, 16:00–18:00 WIB');
        $this->post($urlSimpan, $this->dataPemesanan('16:00'))
            ->assertRedirect($papan)->assertSessionHasErrors('ruangan');
        $this->assertDatabaseCount('reservasi', 1);

        $this->post($urlSimpan, $this->dataPemesanan('17:00'))->assertSessionHasNoErrors();
        $this->post(route('reservasi.store', $this->ruangan('SQ-02')), $this->dataPemesanan('16:00'))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('reservasi', 3);
    }

    public function test_pembatalan_membuka_slot_dan_menjaga_riwayat(): void
    {
        $this->actingAs(User::factory()->create());
        $urlSimpan = route('reservasi.store', $this->ruangan());
        $this->post($urlSimpan, $this->dataPemesanan())->assertSessionHasNoErrors();
        $reservasi = Reservasi::sole();

        $this->patch(route('reservasi.batalkan', $reservasi))->assertRedirect(route('reservasi.show', $reservasi));
        $this->assertSame('dibatalkan', $reservasi->refresh()->status);
        $this->get(route('katalog.tersedia', $this->jadwal()))->assertOk()->assertSee('SQ-01');
        $this->post($urlSimpan, $this->dataPemesanan())->assertSessionHasNoErrors();
        $this->assertDatabaseCount('reservasi', 2);
        $this->assertDatabaseHas('reservasi', ['id' => $reservasi->id, 'status' => 'dibatalkan']);
    }

    public function test_pelanggan_lain_tidak_bisa_melihat_atau_membatalkan(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('reservasi.store', $this->ruangan()), $this->dataPemesanan())->assertSessionHasNoErrors();
        $reservasi = Reservasi::sole();

        $this->actingAs(User::factory()->create());
        $this->get(route('reservasi.index'))->assertOk()->assertDontSee('SQ-01');
        $this->get(route('reservasi.show', $reservasi))->assertForbidden();
        $this->patch(route('reservasi.batalkan', $reservasi))->assertForbidden();
        $this->assertSame('dipesan', $reservasi->refresh()->status);
    }

    public function test_validasi_menolak_waktu_lewat_durasi_nonbulat_dan_ruangan_nonaktif(): void
    {
        $this->actingAs(User::factory()->create());
        $ruangan = $this->ruangan();
        $urlSimpan = route('reservasi.store', $ruangan);

        $this->get(route('katalog.tersedia', $this->jadwal('09:59')))->assertSessionHasErrors('jam_mulai');
        $this->post($urlSimpan, $this->dataPemesanan('09:59'))->assertSessionHasErrors('jam_mulai');
        foreach (['1.5', 0, -1, PHP_INT_MAX] as $durasi) {
            $this->post($urlSimpan, [...$this->dataPemesanan(), 'durasi' => $durasi])->assertSessionHasErrors('durasi');
        }

        $ruangan->update(['aktif' => false]);
        $this->get(route('katalog.tersedia', $this->jadwal()))->assertOk()->assertDontSee('SQ-01')->assertSee('SQ-02');
        $this->get(route('katalog'))->assertOk()->assertDontSee('SQ-01')->assertSee('SQ-02');
        $this->post($urlSimpan, $this->dataPemesanan())->assertSessionHasErrors('ruangan');
        $this->assertDatabaseCount('reservasi', 0);
    }

    public function test_reservasi_boleh_lewat_tengah_malam_dan_tidak_bisa_dibatalkan_setelah_mulai(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('reservasi.store', $this->ruangan()), $this->dataPemesanan('23:15'))->assertSessionHasNoErrors();
        $reservasi = Reservasi::sole();
        $this->assertSame('2030-06-21 01:15:00', $reservasi->selesai->format('Y-m-d H:i:s'));

        $this->travelTo($reservasi->mulai);
        $this->patch(route('reservasi.batalkan', $reservasi))->assertSessionHasErrors('status');
        $this->assertSame('dipesan', $reservasi->refresh()->status);
    }

    public function test_admin_mengelola_tarif_dan_status_tanpa_mengubah_riwayat(): void
    {
        $ruangan = $this->ruangan();
        $tipe = $ruangan->tipeRuangan;
        $pelanggan = User::factory()->create();

        $this->actingAs($pelanggan);
        $this->post(route('reservasi.store', $ruangan), $this->dataPemesanan())->assertSessionHasNoErrors();
        $reservasi = Reservasi::sole();

        $this->actingAs(User::where('role', 'admin')->sole());
        $this->get(route('admin.reservasi.index'))->assertOk()->assertSee($pelanggan->name);
        $this->get(route('admin.reservasi.show', $reservasi))->assertOk()->assertSee($pelanggan->email)->assertSee('Rp56.000');
        $this->get(route('admin.tipe-ruangan.edit', $tipe))->assertOk();
        $this->get(route('admin.ruangan.edit', $ruangan))->assertOk();

        $this->patch(route('admin.tipe-ruangan.update', $tipe), [...$tipe->getAttributes(), 'harga_per_jam' => 30000])
            ->assertRedirect(route('admin.tipe-ruangan.index'))->assertSessionHasNoErrors();
        $this->patch(route('admin.ruangan.update', $ruangan), [
            'kode' => 'SQ-01', 'tipe_ruangan_id' => $tipe->id, 'aktif' => 0,
        ])->assertRedirect(route('admin.ruangan.index'))->assertSessionHasNoErrors();
        $this->patch(route('admin.ruangan.update', $ruangan), [
            'kode' => 'SQ-99', 'tipe_ruangan_id' => $tipe->id, 'aktif' => 0,
        ])->assertSessionHasErrors('kode');
        $this->delete(route('admin.ruangan.destroy', $ruangan))->assertSessionHasErrors('ruangan');
        $this->delete(route('admin.tipe-ruangan.destroy', $tipe))->assertSessionHasErrors('tipe');
        $this->get(route('katalog.tersedia', $this->jadwal('18:00')))->assertOk()->assertDontSee('SQ-01');

        $this->actingAs($pelanggan);
        $this->get(route('reservasi.show', $reservasi))->assertOk()->assertSee('Rp28.000')->assertSee('Rp56.000');
        $this->post(route('reservasi.store', $this->ruangan('SQ-02')), $this->dataPemesanan())
            ->assertRedirect($this->konfirmasi('15:00', 'SQ-02'))->assertSessionHasErrors('harga_tampil');
        $this->get($this->konfirmasi('15:00', 'SQ-02'))->assertOk()->assertSee('Rp60.000');
    }

    public function test_admin_bisa_membuat_dan_menghapus_master_yang_belum_dipakai(): void
    {
        $this->actingAs(User::where('role', 'admin')->sole());

        $this->get(route('admin.tipe-ruangan.create'))->assertOk();
        $this->post(route('admin.tipe-ruangan.store'), [
            'nama' => 'Duo Baru', 'kapasitas' => '2 orang', 'konsol' => 'PS5',
            'tv' => 'TV 50 inci', 'fasilitas' => 'Sofa', 'harga_per_jam' => 25000,
        ])->assertRedirect(route('admin.tipe-ruangan.index'))->assertSessionHasNoErrors();
        $tipe = TipeRuangan::where('nama', 'Duo Baru')->sole();

        $this->get(route('admin.ruangan.create'))->assertOk();
        $this->post(route('admin.ruangan.store'), ['kode' => 'db-02', 'tipe_ruangan_id' => $tipe->id, 'aktif' => '1'])
            ->assertRedirect(route('admin.ruangan.index'))->assertSessionHasNoErrors();
        $ruangan = $this->ruangan('DB-02');

        $this->delete(route('admin.ruangan.destroy', $ruangan))->assertSessionHasNoErrors();
        $this->delete(route('admin.tipe-ruangan.destroy', $tipe))->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('ruangan', ['id' => $ruangan->id]);
        $this->assertDatabaseMissing('tipe_ruangan', ['id' => $tipe->id]);
    }

    private function ruangan(string $kode = 'SQ-01'): Ruangan
    {
        return Ruangan::where('kode', $kode)->sole();
    }

    private function jadwal(string $jam = '15:00'): array
    {
        return ['tanggal' => '2030-06-20', 'jam_mulai' => $jam, 'durasi' => 2];
    }

    private function dataPemesanan(string $jam = '15:00'): array
    {
        return [...$this->jadwal($jam), 'harga_tampil' => 28000];
    }

    private function konfirmasi(string $jam = '15:00', string $kode = 'SQ-01', int $durasi = 2): string
    {
        return route('reservasi.konfirmasi', [$this->ruangan($kode), ...$this->jadwal($jam), 'durasi' => $durasi]);
    }
}
