<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Services\SpkService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

// Data contoh order Desember 2026 (tanggal 1 sampai 12, maksimal 30 order) memakai pelanggan yang sudah ada.
// Pelanggan 3 terbaik bulan November otomatis mendapat diskon 20% / 15% / 10% (sama seperti saat order dibuat lewat aplikasi).
// Jalankan: php artisan db:seed --class=DesemberSeeder  (aman diulang: order 1-14 Desember dihapus lalu dibuat ulang sampai tanggal 12)
class DesemberSeeder extends Seeder
{
    const TAHUN = 2026;
    const BULAN = 12;
    const SAMPAI = 12;
    const MAKS_ORDER = 30;
    const HAPUS_SAMPAI = 14; // batas lama, supaya order tanggal 13-14 dari seeder sebelumnya ikut terhapus

    // jumlah per order untuk paket satuan: [min, maks]
    const QTY_SATUAN = [
        'Bed Cover Jumbo' => [1, 2], 'Bed Cover Besar' => [1, 2], 'Bed Cover Kecil' => [1, 2],
        'Sprei Besar' => [1, 3], 'Sprei Kecil' => [1, 3], 'Sarung Bantal Set' => [1, 3],
        'Kemeja' => [2, 6], 'Kaos' => [2, 6], 'Celana Panjang' => [2, 6], 'Sejadah' => [1, 2],
    ];

    public function run(): void
    {
        mt_srand(20261214); // acak tapi hasilnya sama setiap dijalankan

        $pelanggans = Pelanggan::orderBy('id')->get();
        $pakets = Paket::orderBy('id')->get();
        if ($pelanggans->isEmpty() || $pakets->isEmpty()) {
            $this->command->error('Data pelanggan atau paket masih kosong, seeder dibatalkan.');
            return;
        }

        $ym = sprintf('%d-%02d', self::TAHUN, self::BULAN);
        $svc = app(SpkService::class);
        $penerima = $svc->penerimaDiskon($ym);
        if (!$penerima) {
            $this->command->warn('Belum ada order lunas di bulan November, jadi tidak ada pelanggan yang mendapat diskon.');
        }

        // hapus dump lama (1 sampai 14 Desember, termasuk 13-14 dari versi sebelumnya) supaya seeder aman dijalankan ulang
        $awal = Carbon::create(self::TAHUN, self::BULAN, 1)->startOfDay();
        $akhir = Carbon::create(self::TAHUN, self::BULAN, self::HAPUS_SAMPAI)->endOfDay();
        Order::whereBetween('tanggal', [$awal, $akhir])->delete();

        // ---- 1. rencana kunjungan: [hari, pelanggan]
        $kunjungan = [];

        // tiga pelanggan terbaik bulan lalu datang beberapa kali supaya potongan terlihat
        foreach ($penerima as $kunci => $info) {
            $p = $pelanggans->first(fn ($x) => mb_strtolower(trim($x->nama)) === $kunci);
            if (!$p) {
                continue;
            }
            $hari = range(1, self::SAMPAI);
            shuffle($hari);
            foreach (array_slice($hari, 0, mt_rand(1, 2)) as $h) {
                $kunjungan[] = [$h, $p];
            }
        }

        // pelanggan lain datang acak setiap hari (hari Minggu lebih sepi)
        for ($h = 1; $h <= self::SAMPAI; $h++) {
            $minggu = Carbon::create(self::TAHUN, self::BULAN, $h)->dayOfWeek === 0;
            for ($i = mt_rand($minggu ? 1 : 1, $minggu ? 1 : 3); $i > 0; $i--) {
                $kunjungan[] = [$h, $pelanggans->random()];
            }
        }

        // ---- 2. isi tiap kunjungan dengan 1 sampai 3 paket berbeda (misal bed cover jumbo + celana panjang 5 + kaos 3)
        $baris = [];
        foreach ($kunjungan as [$hari, $p]) {
            $jam = mt_rand(8, 19);
            $menit = mt_rand(0, 59);
            $tanggal = Carbon::create(self::TAHUN, self::BULAN, $hari, $jam, $menit);

            $r = mt_rand(1, 100);
            $banyak = $r <= 50 ? 1 : ($r <= 80 ? 2 : 3);
            foreach ($pakets->random(min($banyak, $pakets->count())) as $paket) {
                $baris[] = [$tanggal, $p, $paket];
            }
        }
        // batasi jadi paling banyak MAKS_ORDER order, order pelanggan penerima diskon diutamakan supaya potongan tetap terlihat
        if (count($baris) > self::MAKS_ORDER) {
            $kunciDiskon = array_keys($penerima);
            $utama = array_values(array_filter($baris, fn ($b) => in_array(mb_strtolower(trim($b[1]->nama)), $kunciDiskon, true)));
            $lain = array_values(array_filter($baris, fn ($b) => !in_array(mb_strtolower(trim($b[1]->nama)), $kunciDiskon, true)));
            $utama = array_slice($utama, 0, self::MAKS_ORDER);
            shuffle($lain);
            $baris = array_merge($utama, array_slice($lain, 0, self::MAKS_ORDER - count($utama)));
        }
        usort($baris, fn ($a, $b) => $a[0] <=> $b[0]);

        // ---- 3. simpan order, diskon dihitung dengan aturan yang sama seperti di aplikasi
        $jumlahOrder = 0;
        $jumlahDiskon = 0;
        $totalPotongan = 0;
        $hariIni = today();

        foreach ($baris as [$tanggal, $p, $paket]) {
            [$min, $maks] = $paket->kategori === 'satuan'
                ? (self::QTY_SATUAN[$paket->nama] ?? [1, 4])
                : [3, 12];
            $jumlah = mt_rand($min, max($min, $maks));

            $subtotal = $jumlah * $paket->tarif;
            $diskon = $svc->diskonUntuk($p->nama, $ym);
            $nominal = $diskon ? (int) round($subtotal * $diskon['persen'] / 100) : 0;
            $total = $subtotal - $nominal;

            // order sebelum hari ini sudah lunas dan diambil, order hari ini dan seterusnya bervariasi
            if ($tanggal->copy()->startOfDay()->lt($hariIni)) {
                [$status, $proses] = ['Sukses', 'Diambil'];
            } else {
                $pilihan = [['Pending', 'Diterima'], ['Pending', 'Dicuci'], ['Sukses', 'Diterima'], ['Sukses', 'Dicuci'], ['Sukses', 'Selesai']];
                [$status, $proses] = $pilihan[mt_rand(0, count($pilihan) - 1)];
            }

            $o = new Order();
            $o->forceFill([
                'pelanggan_id' => $p->id, 'pelanggan' => $p->nama, 'paket_id' => $paket->id, 'jumlah' => $jumlah,
                'total' => $total, 'diskon_persen' => $diskon['persen'] ?? 0, 'diskon_nominal' => $nominal,
                'diskon_peringkat' => $diskon['peringkat'] ?? null,
                'status' => $status, 'proses' => $proses, 'tanggal' => $tanggal,
                'nominal_bayar' => $status === 'Sukses' ? intdiv($total + 9999, 10000) * 10000 : null,
                'dibayar_at' => $status === 'Sukses' ? $tanggal->copy()->addMinutes(mt_rand(5, 90)) : null,
                'created_at' => $tanggal, 'updated_at' => $tanggal,
            ])->save();

            $jumlahOrder++;
            if ($nominal > 0) {
                $jumlahDiskon++;
                $totalPotongan += $nominal;
            }
        }

        $this->command->info("Selesai: {$jumlahOrder} order tanggal 1-" . self::SAMPAI . ' Desember 2026 dibuat.');
        foreach ($penerima as $info) {
            $this->command->line("  Peringkat {$info['peringkat']}: {$info['nama']} (diskon {$info['persen']}%)");
        }
        $this->command->info("{$jumlahDiskon} order terpotong diskon, total potongan Rp " . number_format($totalPotongan, 0, ',', '.'));
    }
}
