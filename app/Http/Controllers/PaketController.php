<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    // batas waktu kerja yang masuk akal untuk tiap satuan waktu: [minimum, maksimum]
    private const BATAS_WAKTU = ['jam' => [1, 48], 'hari' => [1, 14], 'minggu' => [1, 4]];

    public function index()
    {
        return view('paket', ['groups' => Paket::orderBy('id')->get()->groupBy('kategori')]);
    }

    public function store(Request $r)
    {
        // rapikan spasi dulu supaya "Cuci   Express " dan "Cuci Express" dianggap sama
        $r->merge(['nama' => $this->rapikan($r->input('nama'))]);

        $d = $r->validate([
            'kategori' => 'required|in:komplit,dry_clean,satuan',
            'nama' => ['required', 'string', 'min:3', 'max:50', 'regex:/^(?=(?:.*\pL){3})[\pL\pN .\-\/()]+$/u', 'unique:pakets,nama'],
            'tarif' => $this->aturanTarif(),
            'waktu' => $this->aturanWaktu(),
        ], $this->pesan());

        $d['waktu'] = $this->formatWaktu($d['waktu']);
        $d['satuan'] = $d['kategori'] === 'satuan' ? 'pcs' : 'kg';
        $d['minimum'] = 1;
        Paket::create($d);
        return back()->with('ok', 'Paket baru ditambahkan');
    }

    public function update(Request $r, Paket $paket)
    {
        $d = $r->validate([
            'tarif' => $this->aturanTarif(),
            'waktu' => $this->aturanWaktu(),
        ], $this->pesan());

        $d['waktu'] = $this->formatWaktu($d['waktu']);
        $paket->update($d);
        return back()->with('ok', 'Paket diperbarui. Order lama tidak berubah, hanya order baru.');
    }

    public function destroy(Paket $paket)
    {
        if ($paket->orders()->exists()) {
            return back()->withErrors(['paket' => 'Paket ini sudah dipakai di order, jadi tidak bisa dihapus.']);
        }
        $paket->delete();
        return back()->with('ok', 'Paket dihapus');
    }

    private function aturanTarif(): array
    {
        return ['required', 'integer', 'min:1000', 'max:1000000', 'multiple_of:500'];
    }

    private function aturanWaktu(): array
    {
        return ['required', 'string', 'max:20', function ($atribut, $nilai, $gagal) {
            $w = $this->parseWaktu($nilai);
            if (!$w) {
                $gagal('Waktu kerja harus berupa angka diikuti Jam, Hari, atau Minggu. Contoh: 6 Jam atau 2 Hari.');
                return;
            }
            [$n, $satuan] = $w;
            [$min, $maks] = self::BATAS_WAKTU[$satuan];
            if ($n < $min || $n > $maks) {
                $gagal("Waktu kerja untuk satuan $satuan harus antara $min sampai $maks.");
            }
        }];
    }

    private function pesan(): array
    {
        return [
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori tidak valid.',
            'nama.required' => 'Nama paket wajib diisi.',
            'nama.min' => 'Nama paket minimal 3 karakter.',
            'nama.max' => 'Nama paket maksimal 50 karakter.',
            'nama.regex' => 'Nama paket harus memuat minimal 3 huruf dan hanya boleh berisi huruf, angka, spasi, titik, strip, garis miring, atau tanda kurung.',
            'nama.unique' => 'Nama paket ini sudah ada.',
            'tarif.required' => 'Harga wajib diisi.',
            'tarif.integer' => 'Harga harus berupa angka bulat.',
            'tarif.min' => 'Harga minimal Rp 1.000.',
            'tarif.max' => 'Harga maksimal Rp 1.000.000.',
            'tarif.multiple_of' => 'Harga harus kelipatan Rp 500.',
            'waktu.required' => 'Waktu kerja wajib diisi.',
            'waktu.max' => 'Waktu kerja terlalu panjang.',
        ];
    }

    private function rapikan($teks): string
    {
        return trim(preg_replace('/\s+/u', ' ', (string) $teks));
    }

    // "6 jam", "6Jam", "6 JAM" => [6, 'jam']; format lain => null
    private function parseWaktu($teks): ?array
    {
        if (preg_match('/^\s*(\d{1,3})\s*(jam|hari|minggu)\s*$/i', (string) $teks, $m)) {
            return [(int) $m[1], strtolower($m[2])];
        }
        return null;
    }

    // simpan selalu dengan format seragam: "6 Jam", "3 Hari"
    private function formatWaktu(string $teks): string
    {
        [$n, $satuan] = $this->parseWaktu($teks);
        return $n . ' ' . ucfirst($satuan);
    }
}
