<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Nota #{{ str_pad($o->id, 5, '0', STR_PAD_LEFT) }} | Diah Laundry</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/favicon.svg') }}">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{margin:0;padding:28px 16px;background:#eef5fb;color:#0f3552;font-family:'Plus Jakarta Sans',Arial,sans-serif}
.nota{max-width:420px;margin:0 auto;background:#fff;border-radius:18px;padding:26px 24px;box-shadow:0 10px 30px rgba(15,53,82,.12)}
.head{text-align:center;border-bottom:2px dashed #cfe3f5;padding-bottom:14px;margin-bottom:14px}
.head h1{margin:0;line-height:0}
.head p{margin:4px 0 0;font-size:.82rem;color:#5b7a93}
dl{display:grid;grid-template-columns:auto 1fr;gap:6px 14px;margin:0 0 14px;font-size:.9rem}
dt{color:#5b7a93}dd{margin:0;text-align:right;font-weight:600}
table{width:100%;border-collapse:collapse;font-size:.9rem;margin-bottom:10px}
th{background:#e6f3fc;color:#1d7fd1;text-align:left;padding:8px;font-size:.78rem;text-transform:uppercase}
td{padding:9px 8px;border-bottom:1px solid #e6f3fc}
.r{text-align:right}
.total{display:flex;justify-content:space-between;align-items:center;margin-top:12px;padding:12px 14px;border-radius:12px;background:#e6f3fc;font-weight:800;font-size:1.1rem}
.lunas{display:inline-block;margin-top:14px;padding:5px 16px;border:2px solid #1b9e77;border-radius:999px;color:#1b9e77;font-weight:800;letter-spacing:.08em;font-size:.85rem}
.foot{text-align:center;margin-top:14px;font-size:.82rem;color:#5b7a93}
.aksi{max-width:420px;margin:16px auto 0;display:flex;gap:10px;justify-content:center}
.aksi button{font:inherit;font-weight:700;padding:10px 20px;border-radius:12px;cursor:pointer;border:2px solid #1d7fd1;background:#1d7fd1;color:#fff}
.aksi button.out{background:#fff;color:#1d7fd1}
@media print{
  body{background:#fff;padding:0}
  .nota{box-shadow:none;border-radius:0;max-width:100%}
  .noprint{display:none!important}
}
</style>
</head>
<body>
<div class="nota">
  <div class="head">
    <h1><img src="{{ asset('images/logo/logo-navbar.svg') }}" alt="Diah Laundry" style="height:46px;width:auto"></h1>
    <p>Pancoran Barat, Jakarta Selatan</p>
  </div>
  <dl>
    <dt>No. nota</dt><dd>#{{ str_pad($o->id, 5, '0', STR_PAD_LEFT) }}</dd>
    <dt>Tanggal</dt><dd>{{ $o->tanggal->format('d/m/Y') }}</dd>
    <dt>Pelanggan</dt><dd>{{ $o->pelanggan }}@if($o->dataPelanggan?->telepon)<br><small style="font-weight:400;color:#5b7a93">{{ $o->dataPelanggan->telepon }}</small>@endif</dd>
    <dt>Estimasi selesai</dt><dd>{{ $o->estimasiLabel() }}</dd>
  </dl>
  <table>
    <thead><tr><th>Paket</th><th class="r">Jumlah</th><th class="r">Harga</th></tr></thead>
    <tbody><tr>
      <td>{{ $o->paket->nama }}</td>
      <td class="r">{{ $o->jumlah }} {{ $o->paket->satuan }}</td>
      <td class="r">Rp {{ number_format(intdiv($o->subtotal, max($o->jumlah, 1)), 0, ',', '.') }}</td>
    </tr></tbody>
  </table>
  @if($o->diskon_nominal > 0)
  <dl style="margin:0 0 4px">
    <dt>Subtotal</dt><dd>Rp {{ number_format($o->subtotal, 0, ',', '.') }}</dd>
    <dt>Diskon pelanggan terbaik {{ $o->diskon_persen }}%</dt><dd style="color:#127a55">− Rp {{ number_format($o->diskon_nominal, 0, ',', '.') }}</dd>
  </dl>
  @endif
  <div class="total"><span>Total</span><span>Rp {{ number_format($o->total, 0, ',', '.') }}</span></div>
  @if($o->nominal_bayar !== null)
  <dl style="margin:14px 0 0">
    <dt>Dibayar</dt><dd>Rp {{ number_format($o->nominal_bayar, 0, ',', '.') }}</dd>
    <dt>Kembalian</dt><dd>Rp {{ number_format($o->kembalian, 0, ',', '.') }}</dd>
    @if($o->dibayar_at)<dt>Waktu bayar</dt><dd>{{ $o->dibayar_at->format('d/m/Y H:i') }}</dd>@endif
  </dl>
  @endif
  <div style="text-align:center"><span class="lunas">LUNAS</span></div>
  <p class="foot">Terima kasih sudah mencuci di Diah Laundry.<br>Harap bawa nota ini saat mengambil cucian.</p>
</div>
<div class="aksi noprint">
  <button onclick="window.print()">Cetak</button>
  <button class="out" onclick="window.close()">Tutup</button>
</div>
</body>
</html>
