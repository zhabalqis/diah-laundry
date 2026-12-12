<?php

namespace Database\Seeders;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Mengganti data demo dengan 25 pelanggan dari Tabel 3 artikel (November 2026).
// Total frekuensi, kg, dan pembayaran tiap pelanggan sama dengan artikel. Rincian per order (kg, tanggal, jam, uang yang dibayar)
// dibuat bervariasi supaya terlihat seperti transaksi sungguhan, tapi selalu sama setiap kali dijalankan.
// Jalankan: php artisan db:seed --class=ArtikelSeeder
// PERHATIAN: semua order dan pelanggan yang ada akan dihapus dan diganti.
class ArtikelSeeder extends Seeder
{
    // [nama, frekuensi (jumlah order), total kg, total bayar]
    const DATA = [
        ['Siti Aminah', 7, 54, 324000],
        ['Budi Santoso', 6, 45, 270000],
        ['Rina Marlina', 5, 48, 288000],
        ['Hendra Wijaya', 6, 42, 245000],
        ['Dewi Lestari', 5, 52, 235000],
        ['Ahmad Fauzi', 5, 43, 240000],
        ['Nurul Hidayah', 6, 36, 216000],
        ['Rizky Pratama', 4, 44, 255000],
        ['Maya Sari', 4, 38, 228000],
        ['Dedi Kurniawan', 5, 32, 192000],
        ['Fitriani', 4, 35, 205000],
        ['Agus Setiawan', 4, 30, 180000],
        ['Ratna Sari', 3, 34, 195000],
        ['Eko Prasetyo', 4, 24, 144000],
        ['Wulan Dari', 3, 28, 168000],
        ['Fajar Nugroho', 3, 22, 132000],
        ['Indah Ayu', 2, 27, 162000],
        ['Bambang', 3, 20, 115000],
        ['Yuniarti', 2, 23, 138000],
        ['Irfan', 2, 18, 108000],
        ['Sri Wahyuni', 2, 15, 90000],
        ['Dimas Saputra', 2, 12, 72000],
        ['Kartika', 1, 14, 84000],
        ['Reza Pahlevi', 1, 8, 48000],
        ['Nita Anggraini', 1, 6, 36000],
    ];

    const ALAMAT = [
        'Jl. Pancoran Barat Raya No. 12', 'Jl. Pancoran Barat VII No. 4', 'Jl. Pancoran Barat IX No. 21', 'Jl. Duren Tiga Raya No. 8',
        'Jl. Warung Jati Barat No. 15', 'Jl. Kemang Selatan III No. 6', 'Jl. Rawajati Timur No. 3', 'Jl. Kalibata Utara II No. 19',
    ];
    const KODE_HP = ['812', '813', '821', '852', '857', '878', '881', '896'];
    const TARIF = 6000; // Cuci Kering Reguler, sesuai tarif kiloan Rp6.000 per kg di artikel

    // Bagi total kg ke tiap order: minimal 2 kg, sisanya dibagi acak
    private function bagiKg(int $kg, int $f): array
    {
        $h = array_fill(0, $f, $f > 1 ? 2 : $kg);
        if ($f > 1) {
            for ($sisa = $kg - 2 * $f; $sisa > 0; $sisa--) {
                $h[mt_rand(0, $f - 1)]++;
            }
        }
        return $h;
    }

    // Total tiap order = kg x tarif. Kalau total artikel lebih kecil, selisihnya dipotong per Rp1.000 sebanding dengan kg
    private function bagiTotal(array $kgs, int $target): array
    {
        $tot = array_map(fn ($k) => $k * self::TARIF, $kgs);
        $unit = intdiv($target - array_sum($tot), 1000);
        if ($unit === 0) {
            return $tot;
        }
        $arah = $unit < 0 ? -1 : 1;
        $n = abs($unit);
        $sumKg = array_sum($kgs);
        $urut = array_keys($kgs);
        usort($urut, fn ($a, $b) => $kgs[$b] <=> $kgs[$a]);
        foreach ($urut as $i) {
            $bagian = min($n, intdiv(abs($unit) * $kgs[$i], $sumKg));
            $tot[$i] += $arah * 1000 * $bagian;
            $n -= $bagian;
        }
        for ($i = 0; $n > 0; $i = ($i + 1) % count($urut)) {
            $tot[$urut[$i]] += $arah * 1000;
            $n--;
        }
        return $tot;
    }

    // f hari berbeda di bulan November, hari pertama sudah ditentukan
    private function pilihHari(int $hari1, int $f): array
    {
        $hari = [$hari1];
        $sisa = $hari1 < 30 ? range($hari1 + 1, 30) : [];
        while (count($hari) < $f && $sisa) {
            $p = mt_rand(0, count($sisa) - 1);
            $hari[] = $sisa[$p];
            array_splice($sisa, $p, 1);
        }
        sort($hari);
        return $hari;
    }

    public function run(): void
    {
        $tplOrder = Order::orderBy('id')->first();
        if (!$tplOrder) {
            $this->command->error('Tabel order masih kosong. Jalankan php artisan migrate --seed dulu.');
            return;
        }
        $relPel = $tplOrder->dataPelanggan();
        $tplPel = $relPel->getRelated()->newQuery()->orderBy('id')->first();
        $paket = $tplOrder->paket()->getRelated()->newQuery()->where('satuan', 'kg')->get()
            ->sortBy(fn ($p) => $p->tarif == self::TARIF ? 0 : 1)->first();
        if (!$tplPel || !$paket) {
            $this->command->error('Data pelanggan atau paket kiloan tidak ditemukan.');
            return;
        }
        $fkPel = $relPel->getForeignKeyName();
        $fkPaket = $tplOrder->paket()->getForeignKeyName();

        mt_srand(20261110); // acak tapi hasilnya selalu sama
        Model::unguard();
        DB::transaction(function () use ($tplOrder, $tplPel, $paket, $relPel, $fkPel, $fkPaket) {
            Order::query()->delete();
            $relPel->getRelated()->newQuery()->delete();
            $dipakai = [];

            foreach (self::DATA as $i => [$nama, $f, $kg, $total]) {
                do {
                    $hp = '0' . self::KODE_HP[mt_rand(0, count(self::KODE_HP) - 1)] . str_pad((string) mt_rand(0, 9999999), 7, '0', STR_PAD_LEFT);
                } while (isset($dipakai[$hp]));
                $dipakai[$hp] = true;

                // Hari pertama tiap pelanggan naik pelan-pelan supaya kode A1, A2, ... urut seperti artikel
                $hari1 = 1 + intdiv($i * 28, 25);
                $hari = $this->pilihHari($hari1, $f);

                $pel = $tplPel->replicate();
                $pel->nama = $nama;
                $pel->telepon = $hp;
                $pel->alamat = mt_rand(1, 100) <= 40 ? self::ALAMAT[mt_rand(0, count(self::ALAMAT) - 1)] : '';
                $pel->created_at = Carbon::create(2026, 11, $hari1, mt_rand(8, 18), mt_rand(0, 59));
                $pel->save();

                $kgs = $this->bagiKg($kg, $f);
                $totals = $this->bagiTotal($kgs, $total);

                for ($k = 0; $k < $f; $k++) {
                    $waktu = Carbon::create(2026, 11, $hari[$k], mt_rand(8, 19), mt_rand(0, 59));
                    $unit = [1000, 5000, 10000, 50000][mt_rand(0, 3)];

                    $o = $tplOrder->replicate();
                    $o->pelanggan = $nama;
                    $o->{$fkPel} = $pel->getKey();
                    $o->{$fkPaket} = $paket->getKey();
                    $o->jumlah = $kgs[$k];
                    $o->total = $totals[$k];
                    $o->tanggal = $waktu->toDateString();
                    $o->status = 'Sukses';
                    $o->proses = 'Diambil';
                    $attr = $o->getAttributes();
                    if (array_key_exists('nominal_bayar', $attr)) { $o->nominal_bayar = (int) (ceil($totals[$k] / $unit) * $unit); }
                    if (array_key_exists('dibayar_at', $attr)) { $o->dibayar_at = $waktu->copy()->addMinutes(mt_rand(1, 20)); }
                    $o->created_at = $waktu;
                    $o->save();
                }
            }
        });
        Model::reguard();
        $this->command->info('Selesai: 25 pelanggan dan ordernya (November 2026) sudah dimuat.');
    }
}
