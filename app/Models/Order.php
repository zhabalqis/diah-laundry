<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Order extends Model
{
    // urutan proses cucian
    const PROSES = ['Diterima', 'Dicuci', 'Selesai', 'Diambil'];

    protected $guarded = [];
    protected $casts = ['tanggal' => 'date', 'dibayar_at' => 'datetime'];

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }

    // kolom "pelanggan" menyimpan nama (salinan), data lengkapnya ada di tabel pelanggans
    public function dataPelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    // langkah proses berikutnya, atau null kalau sudah Diambil
    public function prosesBerikut(): ?string
    {
        $i = array_search($this->proses, self::PROSES, true);
        return $i === false ? null : (self::PROSES[$i + 1] ?? null);
    }

    // harga sebelum diskon (kolom total sudah dipotong diskon)
    public function getSubtotalAttribute(): int
    {
        return (int) $this->total + (int) $this->diskon_nominal;
    }

    // kembalian = nominal bayar - total; null untuk order lama yang nominalnya tidak tercatat
    public function getKembalianAttribute(): ?int
    {
        return $this->nominal_bayar === null ? null : max($this->nominal_bayar - $this->total, 0);
    }

    /**
     * Estimasi selesai = waktu order + waktu kerja paket ("3 Hari", "6 Jam", dst).
     * Dihitung dari data yang sudah ada, jadi tidak perlu kolom di database.
     */
    public function getEstimasiSelesaiAttribute(): ?Carbon
    {
        $waktu = $this->paket?->waktu;
        if (!$waktu || !preg_match('/(\d+)\s*(menit|jam|hari|minggu)/i', $waktu, $m)) {
            return null;
        }
        $n = (int) $m[1];
        // tanggal hanya berisi tanggal, jam diambil dari saat order dibuat
        $mulai = $this->tanggal->copy()->setTimeFrom($this->created_at ?? now());

        return match (strtolower($m[2])) {
            'menit' => $mulai->addMinutes($n),
            'jam' => $mulai->addHours($n),
            'minggu' => $mulai->addWeeks($n),
            default => $mulai->addDays($n),
        };
    }

    public function estimasiLabel(): string
    {
        $e = $this->estimasi_selesai;
        if (!$e) {
            return '-';
        }

        return preg_match('/jam|menit/i', $this->paket->waktu) ? $e->format('d/m/Y H:i') : $e->format('d/m/Y');
    }
}
