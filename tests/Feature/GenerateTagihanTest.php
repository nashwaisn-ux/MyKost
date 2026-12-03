<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenerateTagihanTest extends TestCase
{
    use RefreshDatabase;

    private function buatSewaAktif(string $tanggalMasuk = '2026-01-15'): Sewa
    {
        $user = User::factory()->create(['role' => 'penghuni']);
        $kamar = Kamar::create([
            'nomor' => '101', 'tipe' => 'AC', 'harga' => 500000, 'status' => 'terisi',
        ]);

        return Sewa::create([
            'user_id' => $user->id,
            'kamar_id' => $kamar->id,
            'tanggal_masuk' => $tanggalMasuk,
            'status' => 'aktif',
        ]);
    }

    public function test_membuat_tagihan_untuk_sewa_aktif(): void
    {
        $sewa = $this->buatSewaAktif();

        $this->artisan('tagihan:generate', ['--periode' => '2026-12'])->assertSuccessful();

        $this->assertDatabaseHas('tagihans', [
            'sewa_id' => $sewa->id,
            'jumlah' => 500000,
            'status' => 'belum',
        ]);
    }

    public function test_tidak_membuat_tagihan_dobel(): void
    {
        $this->buatSewaAktif();

        $this->artisan('tagihan:generate', ['--periode' => '2026-12']);
        $this->artisan('tagihan:generate', ['--periode' => '2026-12']);

        $this->assertSame(1, Tagihan::count());
    }

    public function test_dry_run_tidak_menyimpan(): void
    {
        $this->buatSewaAktif();

        $this->artisan('tagihan:generate', ['--periode' => '2026-12', '--dry-run' => true]);

        $this->assertSame(0, Tagihan::count());
    }

    public function test_sewa_selesai_tidak_ditagih(): void
    {
        $sewa = $this->buatSewaAktif();
        $sewa->update(['status' => 'selesai']);

        $this->artisan('tagihan:generate', ['--periode' => '2026-12']);

        $this->assertSame(0, Tagihan::count());
    }

    public function test_tidak_menagih_sebelum_tanggal_masuk(): void
    {
        $this->buatSewaAktif('2026-12-20');

        $this->artisan('tagihan:generate', ['--periode' => '2026-11']);

        $this->assertSame(0, Tagihan::count());
    }

    public function test_format_periode_salah_gagal(): void
    {
        $this->artisan('tagihan:generate', ['--periode' => 'abc'])->assertFailed();
    }
}