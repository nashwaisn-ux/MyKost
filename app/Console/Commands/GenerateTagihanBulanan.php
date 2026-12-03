<?php

namespace App\Console\Commands;

use App\Models\Sewa;
use App\Models\Tagihan;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

#[Signature('tagihan:generate {--periode= : Format YYYY-MM, default bulan ini} {--dry-run : Hanya tampilkan, tidak menyimpan}')]
#[Description('Buat tagihan bulanan untuk semua sewa yang masih aktif')]
class GenerateTagihanBulanan extends Command
{
    public function handle(): int
    {
        $input = $this->option('periode');

        try {
            $periode = $input
                ? Carbon::createFromFormat('Y-m', $input)->startOfMonth()
                : now()->startOfMonth();
        } catch (\Throwable $e) {
            $this->error('Format periode salah. Gunakan YYYY-MM, contoh: 2026-12');

            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $dibuat = 0;
        $dilewati = 0;

        $sewas = Sewa::with('kamar')->where('status', 'aktif')->get();

        foreach ($sewas as $sewa) {
            // Idempotent: kalau tagihan periode ini sudah ada, lewati
            $sudahAda = Tagihan::where('sewa_id', $sewa->id)
                ->whereDate('periode', $periode->toDateString())
                ->exists();

            // Jangan tagih bulan sebelum penghuni masuk
            $belumMasuk = $sewa->tanggal_masuk->copy()->startOfMonth()->gt($periode);

            if ($sudahAda || $belumMasuk) {
                $dilewati++;
                continue;
            }

            if (! $dryRun) {
                Tagihan::create([
                    'sewa_id'     => $sewa->id,
                    'periode'     => $periode->toDateString(),
                    'jumlah'      => $sewa->kamar->harga,
                    'jatuh_tempo' => $periode->copy()->addDays(9)->toDateString(), // tanggal 10
                    'status'      => 'belum',
                ]);
            }

            $dibuat++;
        }

        $label = $dryRun ? '[DRY RUN] ' : '';
        $pesan = "{$label}Periode {$periode->format('Y-m')}: {$dibuat} tagihan dibuat, {$dilewati} dilewati.";

        $this->info($pesan);

        if (! $dryRun) {
            Log::info($pesan);
        }

        return self::SUCCESS;
    }
}