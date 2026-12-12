<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Collection;

// Satu-satunya tempat hitungan SAW. Dipakai halaman SPK SAW dan Dashboard laundry.
class SpkService
{
    const W = [0.35, 0.30, 0.35]; // Tabel 1 artikel (bobot dari wawancara pemilik)
    const DISKON = [20, 15, 10]; // hadiah diskon (%) untuk peringkat 1, 2, 3
    private array $cachePenerima = [];

    const BLN = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    // $ym = 'YYYY-MM'. Hasil: satu baris per pelanggan (nama dianggap sama walau beda huruf besar atau spasi)
    public function hitung(string $ym): Collection
    {
        [$y, $m] = explode('-', $ym);
        $orders = Order::where('status', 'Sukses')->where('total', '>', 0)->with('paket')
            ->whereYear('tanggal', $y)->whereMonth('tanggal', $m)
            ->orderBy('tanggal')->orderBy('id')->get();

        // Kode A1, A2, ... mengikuti urutan data pelanggan (bukan urutan kemunculan di bulan itu), jadi sama di setiap bulan
        return $orders->groupBy(fn ($o) => mb_strtolower(trim($o->pelanggan)))
            ->sortBy(fn ($g) => sprintf('%010d', (int) $g->min('pelanggan_id')) . mb_strtolower(trim($g->first()->pelanggan)))
            ->values()->map(function ($g, $i) {
            $f = $g->count();
            $kg = $g->filter(fn ($o) => $o->paket->satuan === 'kg')->sum('jumlah');
            $pcs = $g->filter(fn ($o) => $o->paket->satuan === 'pcs')->sum('jumlah');
            // C3 memakai harga sebelum diskon, supaya pelanggan yang dapat diskon tidak dirugikan di penilaian
            $bayar = $g->sum(fn ($o) => $o->total + (int) $o->diskon_nominal);
            $skor = [$this->s1($f), $this->s2(max($kg, $pcs)), $this->s3($bayar)];

            // Normalisasi r = x / 5, lalu Vi = jumlah (w x r)
            $rr = []; $suku = [];
            foreach ([0, 1, 2] as $j) {
                $rr[$j] = $skor[$j] / 5;
                $suku[$j] = round($rr[$j] * self::W[$j], 4);
            }
            $teks = array_filter([$kg ? $kg . ' kg' : null, $pcs ? $pcs . ' pcs' : null]);

            return [
                'kode' => 'A' . ($i + 1), 'nama' => $g->first()->pelanggan, 'frekuensi' => $f,
                'kuantitas' => implode(' + ', $teks), 'total' => $bayar,
                'nilai' => $skor, 'r' => $rr, 'suku' => $suku, 'vi' => round(array_sum($suku), 4),
            ];
        });
    }

    // Bulan ('YYYY-MM') dengan order lunas paling baru, untuk ringkasan di Dashboard
    public function bulanTerakhir(): ?string
    {
        $t = Order::where('status', 'Sukses')->where('total', '>', 0)->max('tanggal');
        return $t ? \Carbon\Carbon::parse($t)->format('Y-m') : null;
    }

    // Diskon (%) untuk peringkat ke-$n (mulai 1). 0 kalau di luar 3 besar.
    public static function diskonPeringkat(int $n): int
    {
        return self::DISKON[$n - 1] ?? 0;
    }

    // 3 pelanggan terbaik bulan lalu beserta diskonnya (untuk Dashboard). Kosong kalau bulan lalu tidak ada order lunas.
    public function terbaikBulanLalu(): ?array
    {
        $lalu = now()->startOfMonth()->subMonth()->format('Y-m');
        $hasil = $this->hitung($lalu);
        if ($hasil->isEmpty()) {
            return null;
        }
        $top = $this->urutkan($hasil)->take(count(self::DISKON))->values()->map(fn ($h, $i) => [
            'peringkat' => $i + 1, 'nama' => $h['nama'], 'vi' => $h['vi'], 'diskon' => self::diskonPeringkat($i + 1),
        ])->all();

        return [
            'top' => $top, 'nama' => $top[0]['nama'], 'vi' => $top[0]['vi'], 'diskon' => $top[0]['diskon'],
            'bulan' => $lalu, 'bulanLabel' => $this->label($lalu), 'bulanIni' => $this->label(now()->format('Y-m')),
        ];
    }

    // Penerima diskon untuk order di bulan $ym ('YYYY-MM'): 3 terbaik dari bulan sebelumnya.
    // Hasil: [nama huruf kecil => [peringkat, persen, nama, vi, bulan acuan]]
    public function penerimaDiskon(string $ym): array
    {
        if (isset($this->cachePenerima[$ym])) {
            return $this->cachePenerima[$ym];
        }
        $lalu = Carbon::createFromFormat('Y-m-d', $ym . '-01')->subMonth()->format('Y-m');
        $top = $this->urutkan($this->hitung($lalu))->take(count(self::DISKON))->values();

        $peta = [];
        foreach ($top as $i => $h) {
            $peta[mb_strtolower(trim($h['nama']))] = [
                'peringkat' => $i + 1, 'persen' => self::diskonPeringkat($i + 1), 'nama' => $h['nama'],
                'vi' => $h['vi'], 'bulan' => $lalu, 'bulanLabel' => $this->label($lalu),
            ];
        }

        return $this->cachePenerima[$ym] = $peta;
    }

    // Diskon untuk satu pelanggan pada order di bulan $ym, atau null kalau tidak berhak
    public function diskonUntuk(string $nama, string $ym): ?array
    {
        return $this->penerimaDiskon($ym)[mb_strtolower(trim($nama))] ?? null;
    }

    // Data lonceng notifikasi di samping nama Admin (angkanya sama dengan kartu di Dashboard)
    public function notifikasi(): array
    {
        $hariIni = today();
        // diskon yang sudah terpakai bulan ini (sampai hari ini)
        $pakai = fn () => Order::with('paket')->where('diskon_persen', '>', 0)
            ->whereYear('tanggal', $hariIni->year)->whereMonth('tanggal', $hariIni->month)
            ->whereDate('tanggal', '<=', $hariIni);

        return [
            'terbaik' => $this->terbaikBulanLalu(),
            'pending' => Order::where('status', 'Pending')->count(),
            'pending_total' => (int) Order::where('status', 'Pending')->sum('total'),
            'siap' => Order::where('proses', 'Selesai')->count(),
            'terpakai' => $pakai()->latest('tanggal')->latest('id')->first(),
            'jumlahTerpakai' => $pakai()->count(),
        ];
    }

    // Peringkat: Vi terbesar. Kalau Vi sama, menang yang total pembayaran (C3) lebih besar, lalu frekuensi (C1) (sesuai artikel)
    public function urutkan(Collection $hasil): Collection
    {
        return $hasil->sort(fn ($a, $b) => [$b['vi'], $b['total'], $b['frekuensi']] <=> [$a['vi'], $a['total'], $a['frekuensi']])->values();
    }

    public function label(string $ym): string
    {
        return self::BLN[(int) substr($ym, 5, 2)] . ' ' . substr($ym, 0, 4);
    }

    private function s1($f) { return $f >= 6 ? 5 : ($f == 5 ? 4 : ($f >= 3 ? 3 : ($f == 2 ? 2 : 1))); }
    private function s2($q) { return $q > 50 ? 5 : ($q > 40 ? 4 : ($q > 25 ? 3 : ($q >= 10 ? 2 : 1))); }
    private function s3($b) { return $b > 250000 ? 5 : ($b > 200000 ? 4 : ($b > 120000 ? 3 : ($b > 50000 ? 2 : 1))); }
}
