@extends('layouts.app')
@section('judul', 'Laporan Transaksi')
@section('isi')

@php
  $bln   = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  $nama  = fn($p) => $bln[(int) substr($p, 5, 2)] . ' ' . substr($p, 0, 4);
  $rp    = fn($x) => 'Rp ' . number_format($x, 0, ',', '.');
  $label = $periode === 'semua' ? 'Semua periode' : $nama($periode);
@endphp

<style>
/* =========================================================
   Laporan Transaksi
   ========================================================= */

/* ---------- Tampilan layar ---------- */
.judul-halaman { margin: 20px 0 14px; }

.lap-bar { align-items: center; margin-bottom: 4px; }
.lap-bar select:focus { border-color: #1d7fd1; box-shadow: 0 0 0 3px #e3f2fd; outline: 0; }
.lap-bar .btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: linear-gradient(135deg, #1d7fd1, #34a8f0);
  box-shadow: 0 6px 14px rgba(29, 127, 209, .25);
}
.lap-bar .btn svg { width: 16px; height: 16px; }

.periode-label {
  display: inline-block;
  margin: 8px 0 4px;
  padding: 4px 12px;
  border-radius: 999px;
  background: #e3f2fd;
  color: #1d7fd1;
  font-size: .85rem;
  font-weight: 700;
}

/* Kartu ringkasan berwarna */
.grid .card { border-left-width: 5px; border-left-style: solid; }
.grid .c-biru   { border-left-color: #1d7fd1; }
.grid .c-teal   { border-left-color: #1fb8b0; }
.grid .c-ungu   { border-left-color: #7c5cd6; }
.grid .c-kuning { border-left-color: #f5b700; }
.grid .c-hijau  { border-left-color: #16995f; }
.grid .c-hijau b { color: #127a55; }
.grid .card span { color: #6f8aa0; font-size: .85rem; }
.grid .card b { display: block; color: #0f3552; }
.grid .c-teal b { color: #138a84; }
.grid .c-kuning b { color: #b98700; }
.grid .c-teal b.besar { font-size: 1.9rem; }

/* Ringkasan: 2 kartu + baris chip */
.grid.ringkas { grid-template-columns: repeat(auto-fit, minmax(210px, 270px)); gap: 14px; margin: 14px 0 10px; }
.grid.ringkas .card { padding: 14px 18px; }
.grid.ringkas .card b,
.grid.ringkas .c-teal b.besar { font-size: 1.6rem; }
.chips { display: flex; flex-wrap: wrap; gap: 8px; margin: 2px 0 16px; }
.chip-i {
  display: inline-flex;
  gap: 6px;
  align-items: center;
  padding: 6px 14px;
  border-radius: 999px;
  background: #eef5fb;
  color: #4d6b82;
  font-size: .86rem;
  font-weight: 600;
}
.chip-i b { color: #0f3552; font-weight: 800; }
.chip-i.kuning { background: #fff4d6; color: #8a6500; }
.chip-i.kuning b { color: #8a6500; }
.chip-i.hijau { background: #dff5ea; color: #127a55; }
.chip-i.hijau b { color: #127a55; }

/* Judul kartu */
.lap h3 { display: flex; align-items: center; gap: 8px; }
.lap h3::before {
  content: "";
  width: 5px;
  height: 1.1em;
  border-radius: 4px;
  background: linear-gradient(180deg, #1d7fd1, #4fd1a5);
}

/* Tabel */
.lap table { width: 100%; border-collapse: separate; border-spacing: 0; }
.lap thead th {
  background: linear-gradient(90deg, #e3f2fd, #e6f7f3);
  color: #3d6f93;
  text-align: left;
}
.lap thead th:first-child { border-radius: 10px 0 0 10px; }
.lap thead th:last-child  { border-radius: 0 10px 10px 0; }
.lap td { border-bottom: 1px solid #eef4f9; }
.lap tbody tr:nth-child(even) td { background: #fafdff; }
.lap tbody tr:hover td { background: #eef7fd; }
.lap tbody tr:last-child td { border-bottom: 0; }
.lap .kanan { text-align: right; }
.lap tfoot td { padding-top: 10px; font-weight: 800; color: #0f3552; border-top: 2px solid #d5e8f5; }
.lap .uang { white-space: nowrap; }

/* Teks cetak hanya muncul saat dicetak */
.cetak-info { display: none; }

/* ---------- Tampilan cetak ---------- */
@media print {
  /* margin 0 menghilangkan header/footer bawaan browser (tanggal, judul, URL) */
  @page { size: A4; margin: 0; }

  body {
    background: #fff !important;
    font-size: 11px;
    line-height: 1.45;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
  }
  .wrap { max-width: none; padding: 14mm 14mm 12mm; }

  h1 { font-size: 1.5rem; margin: 0 0 4px; }
  h3 { font-size: 1rem; margin: 0 0 8px; }

  .grid {
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 10px;
    margin: 10px 0;
  }
  .grid .card { padding: 10px 14px; }
  .grid .card b,
  .grid .c-teal b.besar { font-size: 1.35rem !important; white-space: nowrap; }
  .chips { margin: 4px 0 10px; }
  .chip-i { padding: 3px 10px; font-size: .78rem; }

  .card { box-shadow: none; border-radius: 10px; padding: 12px 14px; margin: 10px 0; }
  .tw { overflow: visible; }

  .lap table { min-width: 0 !important; font-size: 10px; }
  .lap th, .lap td { padding: 4px 8px; }
  thead { display: table-header-group; }
  tfoot { display: table-footer-group; }
  tr { break-inside: avoid; page-break-inside: avoid; }
  .tag { padding: 1px 8px; font-size: .72rem; }

  .periode-label { padding: 2px 10px; }
  .cetak-info {
    display: block;
    margin-top: 10px;
    color: #8aa3b6;
    font-size: .75rem;
    text-align: right;
  }
}
/* judul dan periode sudah terlihat di bar atas dan pilihan periode, jadi hanya dicetak di kertas */
@media screen {
  .judul-cetak, .periode-label { display: none !important; }
  .lap-bar { margin-top: 20px; }
}
</style>

<h1 class="judul-halaman judul-cetak">Laporan Transaksi</h1>

<form method="get" class="row noprint lap-bar">
  <select name="periode" onchange="this.form.submit()" style="flex:0 1 240px" aria-label="Pilih periode">
    @foreach($periodes as $p)
      <option value="{{ $p }}" @selected($periode === $p)>{{ $nama($p) }}</option>
    @endforeach
    <option value="semua" @selected($periode === 'semua')>Semua periode</option>
  </select>

  <button type="button" class="btn" onclick="window.print()">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
    Cetak laporan
  </button>
</form>

<span class="periode-label">Periode: {{ $label }}</span>


{{-- Ringkasan --}}
<div class="grid ringkas">
  <div class="card c-biru">
    <span>Jumlah transaksi</span>
    <b>{{ $orders->count() }}</b>
  </div>

  <div class="card c-teal">
    <span>Total pendapatan (sukses)</span>
    <b class="besar">{{ $rp($pendapatan) }}</b>
  </div>
</div>

<div class="chips">
  <span class="chip-i">Pelanggan aktif <b>{{ $orders->pluck('pelanggan_id')->unique()->count() }}</b></span>
  @if($pending > 0)<span class="chip-i kuning">Menunggu pembayaran <b>{{ $pending }}</b></span>@endif
  @if($diskon > 0)<span class="chip-i hijau">Diskon pelanggan terbaik <b>{{ $rp($diskon) }}</b></span>@endif
</div>


{{-- Rekap per paket --}}
<div class="card lap">
  <h3>Rekap per paket</h3>
  <div class="tw">
    <table style="min-width:420px">
      <thead>
        <tr>
          <th>Paket</th>
          <th>Jumlah order</th>
          <th class="kanan">Pendapatan</th>
        </tr>
      </thead>
      <tbody>
        @forelse($rekap as $n => $r)
          <tr>
            <td>{{ $n }}</td>
            <td>{{ $r['n'] }}</td>
            <td class="kanan uang">{{ $rp($r['total']) }}</td>
          </tr>
        @empty
          <tr><td colspan="3" class="mute">Belum ada transaksi sukses pada periode ini.</td></tr>
        @endforelse
      </tbody>
      @if(count($rekap) > 1)
        <tfoot>
          <tr>
            <td>Total</td>
            <td>{{ collect($rekap)->sum('n') }}</td>
            <td class="kanan uang">{{ $rp($pendapatan) }}</td>
          </tr>
        </tfoot>
      @endif
    </table>
  </div>
</div>


{{-- Daftar transaksi --}}
<div class="card lap">
  <h3>Daftar transaksi</h3>
  <div class="tw">
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Tanggal</th>
          <th>Pelanggan</th>
          <th>Paket</th>
          <th>Jumlah</th>
          <th class="kanan">Total</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $i => $o)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $o->tanggal->format('d/m/Y') }}</td>
            <td>{{ $o->pelanggan }}</td>
            <td>{{ $o->paket->nama }}</td>
            <td>{{ $o->jumlah }} {{ $o->paket->satuan }}</td>
            <td class="kanan uang">{{ $rp($o->total) }}@if($o->diskon_persen > 0)<br><small style="color:#127a55;font-weight:700">Diskon {{ $o->diskon_persen }}% (−{{ $rp($o->diskon_nominal) }})</small>@endif</td>
            <td><span class="tag {{ $o->status === 'Sukses' ? 'ok' : '' }}">{{ $o->status }}</span></td>
          </tr>
        @empty
          <tr><td colspan="7" class="mute">Belum ada transaksi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <p class="cetak-info">Dicetak pada {{ now()->format('d/m/Y H:i') }} · Diah Laundry</p>
</div>

@endsection