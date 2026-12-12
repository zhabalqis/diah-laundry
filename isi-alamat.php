<?php
/*
 * Mengisi alamat pelanggan yang MASIH KOSONG dengan alamat contoh
 * (sekitar Pancoran Barat / Jakarta Selatan).
 * Alamat yang sudah terisi tidak diubah.
 *
 * Jalankan dari folder root proyek Laravel:   php isi-alamat.php
 */

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

// Cari nama tabel pelanggan
$tabel = null;
foreach (['pelanggans', 'pelanggan'] as $t) {
    if (Schema::hasTable($t)) { $tabel = $t; break; }
}
if (!$tabel || !Schema::hasColumn($tabel, 'alamat')) {
    echo "Tabel pelanggan atau kolom alamat tidak ditemukan. Tidak ada yang diubah.\n";
    exit(1);
}

$jalan = [
    'Jl. Pancoran Barat VII',
    'Jl. Pancoran Barat IX',
    'Jl. Duren Tiga Raya',
    'Jl. Duren Tiga Selatan',
    'Jl. Kalibata Timur IV',
    'Jl. Kalibata Utara II',
    'Jl. Pengadegan Selatan',
    'Jl. Pengadegan Timur Raya',
    'Jl. Rawajati Timur',
    'Jl. Warung Buncit Raya',
    'Jl. Mampang Prapatan VI',
    'Jl. Tebet Barat Dalam II',
    'Jl. Cikoko Barat III',
    'Jl. Pejaten Barat',
];

$kosong = DB::table($tabel)
    ->where(function ($q) { $q->whereNull('alamat')->orWhere('alamat', ''); })
    ->orderBy('id')
    ->pluck('id');

DB::transaction(function () use ($kosong, $tabel, $jalan) {
    foreach ($kosong as $n => $id) {
        $alamat = $jalan[$n % count($jalan)] . ' No. ' . (($id * 7) % 40 + 1);
        DB::table($tabel)->where('id', $id)->update(['alamat' => $alamat]);
    }
});

echo "Selesai. {$kosong->count()} alamat kosong sudah diisi.\n";
