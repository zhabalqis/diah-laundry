<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Membuat semua order berstatus selesai: order Desember yang belum dibayar dilunasi, lalu semua cucian ditandai Diambil.
// Order November yang belum dibayar (kalau ada) TIDAK dilunasi, supaya hasil SPK November tetap sama dengan artikel.
// Tidak menghapus apa pun dan aman dijalankan ulang.
// Jalankan: php artisan db:seed --class=SelesaikanSemuaOrderSeeder
class SelesaikanSemuaOrderSeeder extends Seeder
{
    const MULAI_DESEMBER = '2026-12-01';

    public function run(): void
    {
        $dilunasi = 0;
        $diambil = 0;

        DB::transaction(function () use (&$dilunasi, &$diambil) {
            // 1. order Desember yang belum dibayar menjadi lunas (dibayar dengan uang pecahan, dibulatkan ke atas)
            $belumBayar = Order::where('status', 'Pending')->whereDate('tanggal', '>=', self::MULAI_DESEMBER)->orderBy('id')->get();
            foreach ($belumBayar as $i => $o) {
                $unit = [1000, 5000, 10000, 50000][$i % 4];
                $dasar = $o->tanggal->copy()->setTimeFrom($o->created_at ?? now());
                $o->update([
                    'status' => 'Sukses',
                    'nominal_bayar' => (int) (ceil($o->total / $unit) * $unit),
                    'dibayar_at' => $dasar->addMinutes(10),
                ]);
                $dilunasi++;
            }

            // 2. semua order lunas ditandai sudah diambil
            $diambil = Order::where('status', 'Sukses')->where('proses', '!=', 'Diambil')->update(['proses' => 'Diambil']);
        });

        $this->command->info("Selesai: $dilunasi order dilunasi, $diambil order ditandai Diambil.");

        $sisa = Order::where('status', 'Pending')->count();
        if ($sisa > 0) {
            $this->command->warn("$sisa order (sebelum Desember) masih belum dibayar dan sengaja tidak diubah, supaya SPK November tetap sama dengan artikel.");
        }
    }
}
