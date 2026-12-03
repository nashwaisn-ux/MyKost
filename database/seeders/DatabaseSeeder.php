<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Keluhan;
use App\Models\Pengumuman;
use App\Models\Pembayaran;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Pemilik Kos',
            'email' => 'admin@kos.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081200000000',
        ]);

        // Kamar (foto dikosongkan, bisa diunggah lewat menu Kamar)
        $kamars = collect([
            ['101', 'AC Putra', 600000, 'kosong', 'AC, kasur, lemari, kamar mandi dalam'],
            ['102', 'AC Putra', 600000, 'kosong', 'AC, kasur, lemari, kamar mandi dalam'],
            ['103', 'Non-AC Putri', 450000, 'kosong', 'Kipas, kasur, lemari'],
            ['104', 'Non-AC Putri', 450000, 'kosong', 'Kipas, kasur, lemari'],
            ['105', 'AC Putri', 650000, 'perbaikan', 'AC, kasur, lemari, kamar mandi dalam'],
        ])->map(fn ($k) => Kamar::create([
            'nomor' => $k[0], 'tipe' => $k[1], 'harga' => $k[2],
            'status' => $k[3], 'fasilitas' => $k[4],
        ]));

        // Penghuni + sewa aktif untuk 3 kamar pertama
        $penghuni = collect([
            ['Budi Santoso', 'budi@kos.test'],
            ['Siti Aminah', 'siti@kos.test'],
            ['Andi Pratama', 'andi@kos.test'],
        ])->map(fn ($p) => User::create([
            'name' => $p[0], 'email' => $p[1],
            'password' => Hash::make('password'),
            'role' => 'penghuni', 'phone' => '0812' . random_int(10000000, 99999999),
        ]));

        // Penghuni tanpa sewa (untuk mencoba check-in)
        User::create([
            'name' => 'Dewi Lestari', 'email' => 'dewi@kos.test',
            'password' => Hash::make('password'), 'role' => 'penghuni',
        ]);

        foreach ($penghuni as $i => $user) {
            $kamar = $kamars[$i];

            $sewa = Sewa::create([
                'user_id' => $user->id,
                'kamar_id' => $kamar->id,
                'tanggal_masuk' => now()->subMonths(2)->startOfMonth()->addDays(4),
                'status' => 'aktif',
            ]);
            $kamar->update(['status' => 'terisi']);

            // Tagihan 3 bulan terakhir: 2 bulan lalu lunas, bulan lalu bervariasi, bulan ini belum
            foreach ([2, 1, 0] as $mundur) {
                $periode = now()->subMonths($mundur)->startOfMonth();

                $status = match (true) {
                    $mundur === 2 => 'lunas',
                    $mundur === 1 => ['lunas', 'menunggu', 'belum'][$i],
                    default => 'belum',
                };

                $tagihan = Tagihan::create([
                    'sewa_id' => $sewa->id,
                    'periode' => $periode->toDateString(),
                    'jumlah' => $kamar->harga,
                    'jatuh_tempo' => $periode->copy()->addDays(9)->toDateString(),
                    'status' => $status,
                ]);

                // Riwayat pembayaran hanya untuk yang lunas/menunggu.
                // Berkas bukti tidak ada di disk (data demo), jadi tombol "Lihat bukti" menghasilkan 404.
                if (in_array($status, ['lunas', 'menunggu'])) {
                    Pembayaran::create([
                        'tagihan_id' => $tagihan->id,
                        'bukti_transfer' => 'bukti-transfer/demo.jpg',
                        'tanggal_bayar' => $periode->copy()->addDays(3)->toDateString(),
                        'status' => $status === 'lunas' ? 'diterima' : 'pending',
                    ]);
                }
            }

            Keluhan::create([
                'user_id' => $user->id,
                'kamar_id' => $kamar->id,
                'judul' => ['AC kurang dingin', 'Lampu kamar mandi mati', 'Wifi lambat'][$i],
                'deskripsi' => 'Mohon dicek, sudah beberapa hari seperti ini.',
                'status' => ['baru', 'diproses', 'selesai'][$i],
                'tanggapan' => $i > 0 ? 'Sudah kami tindak lanjuti.' : null,
            ]);
        }

        Pengumuman::create([
            'judul' => 'Selamat datang di MyKost',
            'isi' => "Pembayaran paling lambat tanggal 10 setiap bulan.\nUpload bukti transfer lewat menu Tagihan.",
        ]);
    }
}