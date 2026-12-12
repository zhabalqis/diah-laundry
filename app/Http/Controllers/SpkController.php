<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\SpkService;
use Illuminate\Http\Request;

class SpkController extends Controller
{
    // Hasil Akhir (route 'spk')
    public function index(Request $r) { return view('spk.hasil', $this->data($r)); }
    public function kriteria() { return view('spk.kriteria', ['bobot' => SpkService::W]); }
    public function penilaian(Request $r) { return view('spk.penilaian', $this->data($r)); }

    // Halaman lama digabung: diarahkan ke halaman baru supaya link lama tidak error
    public function subkriteria() { return redirect()->route('spk.kriteria'); }
    public function alternatif(Request $r) { return redirect()->route('spk.penilaian', $r->query()); }
    public function perhitungan(Request $r) { return redirect()->to(route('spk', $r->query() + ['hitung' => 1]) . '#detail'); }

    private function data(Request $r): array
    {
        $svc = app(SpkService::class);

        // Daftar bulan yang punya order lunas, terbaru di atas
        $daftarBulan = Order::where('status', 'Sukses')->where('total', '>', 0)->get(['tanggal'])
            ->map(fn ($o) => $o->tanggal->format('Y-m'))->unique()->sortDesc()
            ->mapWithKeys(fn ($k) => [$k => $svc->label($k)])->all();
        if (!$daftarBulan) {
            $k = now()->format('Y-m');
            $daftarBulan = [$k => $svc->label($k)];
        }
        $bulanDipilih = $r->query('bulan');
        if (!is_string($bulanDipilih) || !isset($daftarBulan[$bulanDipilih])) {
            $bulanDipilih = array_key_first($daftarBulan);
        }
        [$y, $m] = explode('-', $bulanDipilih);

        $hasil = $svc->hitung($bulanDipilih);

        $next = \Carbon\Carbon::createFromDate((int) $y, (int) $m, 1)->addMonth();
        $bulanBerikut = SpkService::BLN[$next->month] . ' ' . $next->year;

        $peringkat = $svc->urutkan($hasil)->map(fn ($h) => (object) [
            'nama' => $h['nama'], 'frekuensi' => $h['frekuensi'], 'kuantitas' => $h['kuantitas'],
            'total' => $h['total'], 'skor' => $h['vi'],
        ]);

        $q = trim((string) $r->query('q', ''));

        return [
            'hitung' => $r->boolean('hitung'), 'q' => $q,
            'bulanLabel' => $daftarBulan[$bulanDipilih], 'daftarBulan' => $daftarBulan, 'bulanDipilih' => $bulanDipilih,
            'peringkat' => $peringkat, 'hasil' => $hasil, 'bobot' => SpkService::W,
            'diskonList' => SpkService::DISKON, 'bulanBerikut' => $bulanBerikut,
        ];
    }
}
