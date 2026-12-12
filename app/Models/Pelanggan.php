<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pelanggan extends Model
{
    protected $guarded = [];

    // nomor HP Indonesia: 08 diikuti 8 sampai 11 angka
    const ATURAN_TELEPON = '/^08\d{8,11}$/';

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // "+62 812-3456-7890", "6281234567890", "8123456789" => "081234567890", "081234567890"
    public static function normalisasiTelepon($teks): string
    {
        $angka = preg_replace('/\D+/', '', (string) $teks);
        if (str_starts_with($angka, '62')) {
            $angka = '0' . substr($angka, 2);
        } elseif (str_starts_with($angka, '8')) {
            $angka = '0' . $angka;
        }
        return $angka;
    }

    public static function rapikanNama($teks): string
    {
        return Str::title(trim(preg_replace('/\s+/u', ' ', (string) $teks)));
    }
}
