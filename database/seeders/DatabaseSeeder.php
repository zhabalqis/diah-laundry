<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate(['name' => 'Admin', 'username' => 'admin', 'email' => 'admin@mail.com', 'password' => Hash::make('admin')]);

        // Data paket sama seperti proyek PHP sebelumnya
        $data = [
            ['komplit', 'Cuci Komplit Reguler', '3 Hari', 7500], ['komplit', 'Cuci Komplit Kilat', '1 Hari', 10000], ['komplit', 'Cuci Komplit Express', '6 Jam', 15000],
            ['dry_clean', 'Cuci Kering Reguler', '3 Hari', 6000], ['dry_clean', 'Cuci Kering Kilat', '1 Hari', 8000], ['dry_clean', 'Cuci Kering Express', '6 Jam', 12000],
            ['satuan', 'Bed Cover Jumbo', '1 Hari', 40000], ['satuan', 'Bed Cover Besar', '1 Hari', 35000], ['satuan', 'Bed Cover Kecil', '1 Hari', 25000],
            ['satuan', 'Sprei Besar', '1 Hari', 10000], ['satuan', 'Sprei Kecil', '1 Hari', 5000], ['satuan', 'Sarung Bantal Set', '1 Hari', 5000],
            ['satuan', 'Kemeja', '1 Hari', 15000], ['satuan', 'Kaos', '1 Hari', 10000], ['satuan', 'Celana Panjang', '1 Hari', 10000], ['satuan', 'Sejadah', '1 Hari', 10000],
        ];
        $p = [];
        foreach ($data as [$k, $n, $w, $t]) {
            $p[$n] = Paket::create(['kategori' => $k, 'nama' => $n, 'satuan' => $k === 'satuan' ? 'pcs' : 'kg', 'tarif' => $t, 'waktu' => $w, 'minimum' => 1]);
        }

        // [nama, no. HP, jumlah order, kg atau pcs per order, paket, proses order hari ini]
        $daftar = [
            ['Siti', '081234567801', 7, 9, 'Cuci Komplit Kilat', 'Selesai'],
            ['Budi', '081234567802', 6, 8, 'Cuci Komplit Reguler', 'Dicuci'],
            ['Rina', '081234567803', 3, 10, 'Cuci Kering Reguler', 'Diterima'],
            ['Dewi', '081234567804', 2, 5, 'Cuci Komplit Reguler', 'Selesai'],
            ['Andi', '081234567805', 1, 3, 'Kemeja', 'Diambil'],
        ];
        foreach ($daftar as [$nama, $hp, $n, $q, $paket, $prosesHariIni]) {
            $pelanggan = Pelanggan::create(['nama' => $nama, 'telepon' => $hp]);
            for ($k = 0; $k < $n; $k++) {
                $total = $q * $p[$paket]->tarif;
                $tanggal = now()->subDays($k * 2);
                Order::create([
                    'pelanggan_id' => $pelanggan->id, 'pelanggan' => $nama, 'paket_id' => $p[$paket]->id, 'jumlah' => $q,
                    'total' => $total, 'status' => 'Sukses', 'tanggal' => $tanggal,
                    // order hari ini punya proses bervariasi, order sebelumnya sudah diambil
                    'proses' => $k === 0 ? $prosesHariIni : 'Diambil',
                    // dibayar dengan uang pecahan, dibulatkan ke atas per Rp 10.000
                    'nominal_bayar' => intdiv($total + 9999, 10000) * 10000,
                    'dibayar_at' => $tanggal->copy()->setTime(10, 0),
                ]);
            }
        }
    }
}
