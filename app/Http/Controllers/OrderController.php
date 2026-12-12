<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Services\SpkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->query('q', ''));
        $proses = (string) $r->query('proses', '');
        if (!in_array($proses, Order::PROSES, true)) {
            $proses = '';
        }

        $orders = Order::with(['paket', 'dataPelanggan'])
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . addcslashes($q, '%_\\') . '%';
                $query->where(function ($w) use ($like) {
                    $w->where('pelanggan', 'like', $like)
                        ->orWhereHas('paket', fn ($p) => $p->where('nama', 'like', $like))
                        ->orWhereHas('dataPelanggan', fn ($p) => $p->where('telepon', 'like', $like));
                });
            })
            ->when($proses !== '', fn ($query) => $query->where('proses', $proses))
            ->latest('tanggal')->latest('id')
            ->paginate(10)
            ->withQueryString();

        $hariIni = today();

        // ringkasan angka
        $stat = [
            'order' => Order::count(),
            'order_hari_ini' => Order::whereDate('tanggal', $hariIni)->count(),
            'pendapatan_hari_ini' => (int) Order::where('status', 'Sukses')->whereDate('tanggal', $hariIni)->sum('total'),
            'pending' => Order::where('status', 'Pending')->count(),
            'pending_total' => (int) Order::where('status', 'Pending')->sum('total'),
            'pendapatan_bulan' => (int) Order::where('status', 'Sukses')
                ->whereYear('tanggal', $hariIni->year)->whereMonth('tanggal', $hariIni->month)->sum('total'),
            'diproses' => Order::whereIn('proses', ['Diterima', 'Dicuci'])->count(),
            'siap_diambil' => Order::where('proses', 'Selesai')->count(),
            // kartu ringkasan Dashboard (bulan berjalan)
            'order_bulan' => Order::whereYear('tanggal', $hariIni->year)->whereMonth('tanggal', $hariIni->month)->count(),
            'diskon_bulan' => (int) Order::whereYear('tanggal', $hariIni->year)->whereMonth('tanggal', $hariIni->month)->sum('diskon_nominal'),
            'order_diskon_bulan' => Order::where('diskon_persen', '>', 0)->whereYear('tanggal', $hariIni->year)->whereMonth('tanggal', $hariIni->month)->count(),
            'pelanggan_aktif' => Order::whereYear('tanggal', $hariIni->year)->whereMonth('tanggal', $hariIni->month)->distinct()->count('pelanggan_id'),
            'pelanggan_total' => Pelanggan::count(),
        ];

        return view('orders', [
            'pakets' => Paket::all(),
            'pelanggans' => Pelanggan::orderBy('nama')->get(['id', 'nama', 'telepon']),
            'orders' => $orders,
            'q' => $q,
            'proses' => $proses,
            'stat' => $stat,
        ]);
    }

    public function store(Request $r)
    {
        // pelanggan baru bisa dibuat langsung dari form order
        $baru = $r->input('pelanggan_id') === 'baru';
        if ($baru) {
            $r->merge([
                'nama_baru' => Pelanggan::rapikanNama($r->input('nama_baru')),
                'telepon_baru' => Pelanggan::normalisasiTelepon($r->input('telepon_baru')),
            ]);
        }

        // jumlah harus bilangan bulat minimal 1, jadi angka 0 ditolak
        $d = $r->validate([
            'pelanggan_id' => ['required', function ($atribut, $nilai, $gagal) {
                if ($nilai !== 'baru' && !Pelanggan::whereKey($nilai)->exists()) {
                    $gagal('Pilih pelanggan dari daftar, atau pilih "Pelanggan baru".');
                }
            }],
            'nama_baru' => ['exclude_unless:pelanggan_id,baru', 'required', 'string', 'min:2', 'max:60', 'regex:/^(?=(?:.*\pL){2})[\pL .\'\-]+$/u'],
            'telepon_baru' => ['exclude_unless:pelanggan_id,baru', 'required', 'regex:' . Pelanggan::ATURAN_TELEPON, 'unique:pelanggans,telepon'],
            'paket_id' => 'required|exists:pakets,id',
            'jumlah' => 'required|integer|min:1|max:9999',
        ], [
            'pelanggan_id.required' => 'Pilih pelanggan terlebih dahulu.',
            'nama_baru.required' => 'Nama pelanggan baru wajib diisi.',
            'nama_baru.min' => 'Nama pelanggan minimal 2 karakter.',
            'nama_baru.regex' => 'Nama pelanggan hanya boleh berisi huruf, spasi, titik, apostrof, dan strip.',
            'telepon_baru.required' => 'Nomor HP pelanggan baru wajib diisi.',
            'telepon_baru.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'telepon_baru.unique' => 'Nomor HP ini sudah terdaftar. Pilih pelanggan tersebut dari daftar.',
        ]);

        $paket = Paket::findOrFail($d['paket_id']);
        if ($d['jumlah'] < $paket->minimum) {
            return back()->withErrors(['jumlah' => 'Minimal order paket ini ' . $paket->minimum . ' ' . $paket->satuan])->withInput();
        }

        $diskon = null;
        $order = null;
        DB::transaction(function () use ($d, $baru, $paket, &$diskon, &$order) {
            $pelanggan = $baru
                ? Pelanggan::create(['nama' => $d['nama_baru'], 'telepon' => $d['telepon_baru']])
                : Pelanggan::findOrFail($d['pelanggan_id']);

            $subtotal = $d['jumlah'] * $paket->tarif;

            // Diskon otomatis: 3 pelanggan terbaik bulan lalu (hasil SAW) dipotong di bulan ini
            $diskon = app(SpkService::class)->diskonUntuk($pelanggan->nama, now()->format('Y-m'));
            $nominal = $diskon ? (int) round($subtotal * $diskon['persen'] / 100) : 0;

            $order = Order::create([
                'pelanggan_id' => $pelanggan->id,
                'pelanggan' => $pelanggan->nama,
                'paket_id' => $paket->id,
                'jumlah' => $d['jumlah'],
                'total' => $subtotal - $nominal,
                'diskon_persen' => $diskon['persen'] ?? 0,
                'diskon_nominal' => $nominal,
                'diskon_peringkat' => $diskon['peringkat'] ?? null,
                'status' => 'Pending',
                'proses' => 'Diterima',
                'tanggal' => now(),
            ]);
        });

        $pesan = 'Order berhasil ditambahkan';
        if ($diskon && $order->diskon_nominal > 0) {
            $pesan .= '. Diskon ' . $diskon['persen'] . '% untuk ' . $order->pelanggan . ' (pelanggan terbaik peringkat '
                . $diskon['peringkat'] . ' ' . $diskon['bulanLabel'] . ') otomatis dipotong Rp '
                . number_format($order->diskon_nominal, 0, ',', '.') . '. Total yang dibayar Rp '
                . number_format($order->total, 0, ',', '.');
        }

        return back()->with('ok', $pesan);
    }

    public function bayar(Request $r, Order $order)
    {
        if ($order->status === 'Sukses') {
            return back()->withErrors(['nominal' => 'Order ini sudah dibayar.']);
        }
        $d = $r->validate(['nominal' => 'required|integer|min:1|max:999999999']);
        if ($d['nominal'] < $order->total) {
            return back()->withErrors(['nominal' => 'Nominal kurang dari total Rp ' . number_format($order->total, 0, ',', '.')]);
        }
        $order->update(['status' => 'Sukses', 'nominal_bayar' => $d['nominal'], 'dibayar_at' => now()]);
        $kembali = $d['nominal'] - $order->total;
        return back()->with('ok', 'Pembayaran berhasil. Kembalian Rp ' . number_format($kembali, 0, ',', '.'));
    }

    // maju satu langkah: Diterima, Dicuci, Selesai, Diambil
    public function proses(Request $r, Order $order)
    {
        $berikut = $order->prosesBerikut();
        if ($berikut === null) {
            return back()->withErrors(['proses' => 'Cucian ini sudah berstatus Diambil.']);
        }
        if ($r->input('ke') !== $berikut) {
            return back()->withErrors(['proses' => 'Status order sudah berubah. Muat ulang halaman lalu coba lagi.']);
        }
        if ($berikut === 'Diambil' && $order->status !== 'Sukses') {
            return back()->withErrors(['proses' => 'Order ' . $order->pelanggan . ' belum dibayar. Selesaikan pembayaran sebelum cucian diambil.']);
        }
        $order->update(['proses' => $berikut]);
        return back()->with('ok', 'Cucian ' . $order->pelanggan . ' ditandai ' . $berikut);
    }

    // nota hanya untuk order yang sudah dibayar
    public function nota(Order $order)
    {
        abort_unless($order->status === 'Sukses', 404);

        return view('nota', ['o' => $order->load(['paket', 'dataPelanggan'])]);
    }

    public function destroy(Request $r, Order $order)
    {
        $order->delete();

        // kembali ke halaman 1 dengan filter yang sama, supaya tidak mendarat di halaman kosong
        return redirect()->route('orders', array_filter($r->only('q', 'proses')))
            ->with('ok', 'Order berhasil dihapus');
    }
}
