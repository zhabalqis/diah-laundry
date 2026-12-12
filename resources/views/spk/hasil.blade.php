@extends('layouts.app')
@section('judul', 'Hasil Perhitungan SAW')
@section('isi')
@include('spk._style')
@php
  $f4 = fn($x) => number_format($x, 4, ',', '.');
  $f2 = fn($x) => number_format($x, 2, ',', '.');
  $rp = fn($x) => 'Rp ' . number_format($x, 0, ',', '.');
  $juara = $peringkat->first();
  $tampil = $hitung && $juara;
  $cocok = fn($nama) => $q === '' || mb_stripos($nama, $q) !== false;
  $top3 = $peringkat->take(count($diskonList))->values();
@endphp
<style>
.sx .btn2 .ic{flex:none;width:20px;height:20px}
.sx .hsl{display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start}
@media(max-width:900px){.sx .hsl{grid-template-columns:1fr}}
.sx .sum{display:flex;gap:14px;align-items:center}
.sx .sum .ico{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;background:#ece9fb;color:#5b4bc4;font-weight:800;flex:none}
.sx .sum small{display:block;color:var(--muted);font-size:.8rem}.sx .sum b{display:block;font-size:1.15rem}
.sx .flt{display:flex;flex-direction:column;gap:10px}
.sx .flt input[type=search],.sx .flt select{width:100%;font:inherit;padding:10px 14px;border-radius:12px;border:1px solid #d3e3ef;background:#fff;color:var(--navy)}
.sx .flt .row{display:flex;justify-content:space-between;align-items:center}
.sx .flt .reset{font-size:.8rem;color:var(--muted);text-decoration:none;border:1px solid #d3e3ef;border-radius:8px;padding:3px 10px}
.sx .flt button{font:inherit;font-weight:700;padding:10px;border-radius:12px;border:0;background:var(--blue);color:#fff;cursor:pointer}
.sx .flt button:hover{background:#176bb3}
.sx .kosong{text-align:center;color:var(--muted);padding:28px 0;margin:0}
.sx .tier{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px}
@media print{.sx .flt,.sx .acts,.sx .hsl>.card2:last-child{display:none}.sx .hsl{grid-template-columns:1fr}}

/* ===== Rapikan: filter satu baris + kartu diskon ringkas ===== */
.sx .hsl{grid-template-columns:minmax(0,1fr) minmax(0,1.6fr);align-items:stretch}
.sx .hsl>.card2{display:flex;flex-direction:column;justify-content:center}
.sx form.flt{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(0,1fr);gap:10px;align-items:center}
.sx form.flt .row{grid-column:1/-1}
.sx form.flt input[type=search],.sx form.flt select{min-width:0;height:42px;padding:0 14px}
.sx form.flt button{height:42px;padding:0 24px;white-space:nowrap}
@media(max-width:900px){.sx .hsl{grid-template-columns:1fr}}
@media(max-width:560px){.sx form.flt{grid-template-columns:1fr}}
.sx .reward-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:0}
@media(max-width:900px){.sx .reward-grid{grid-template-columns:1fr}}
.sx .rw{--ac:#aebccb;--pc:#3c4a57;background:#fff;border:1px solid var(--line);border-top:4px solid var(--ac);border-radius:16px;box-shadow:0 2px 10px #0b3a5c0a;overflow:hidden;display:flex;flex-direction:column}
.sx .rw.t1{--ac:#f5b700;--pc:#a86e00;background:linear-gradient(180deg,#fffaf0,#fff 75%)}
.sx .rw.t3{--ac:#f2a45b;--pc:#8a4a10}
.sx .rw-hd{display:flex;align-items:center;gap:12px;padding:16px 18px 14px}
.sx .rw-rk{flex:none;width:40px;height:40px;border-radius:50%;display:grid;place-items:center;font-weight:800;font-size:1.05rem;background:var(--ac);color:#3a2a00}
.sx .rw-nm{flex:1;min-width:0}
.sx .rw-nm small{display:block;font-size:.7rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#8aa3b6}
.sx .rw-nm b{display:block;font-size:1.1rem;line-height:1.25;overflow-wrap:anywhere}
.sx .rw-pct{flex:none;font-size:1.9rem;font-weight:800;line-height:1;color:var(--pc)}
.sx .rw-pct em{font-style:normal;font-size:1.1rem;margin-left:1px}
.sx .rw-ft{margin-top:auto;display:flex;justify-content:space-between;align-items:center;gap:6px 10px;flex-wrap:wrap;padding:11px 18px;background:#f6fafd;border-top:1px solid var(--line);font-size:.82rem;color:var(--muted)}
.sx .rw-hg s{color:#9bb0c1;margin-right:4px}
.sx .rw-hg b{color:var(--navy);font-size:.95rem}

/* ===== Tampilan cetak ===== */
@media print{
  @page{size:A4 landscape;margin:10mm}
  body{background:#fff!important;font-size:11px;line-height:1.45;-webkit-print-color-adjust:exact;print-color-adjust:exact}
  .wrap{max-width:none;padding:0}
  .sx{padding:0;gap:10px}
  .sx h1{font-size:1.5rem}
  .sx .hsl{grid-template-columns:1fr}
  .sx .card2{box-shadow:none;border-radius:10px;padding:12px 14px;break-inside:avoid}
  .sx #detail{break-inside:auto}
  .sx .reward-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
  .sx .rw{box-shadow:none;break-inside:avoid}
  .sx .rw-hd{padding:10px 12px}
  .sx .rw-rk{width:32px;height:32px}
  .sx .rw-pct{font-size:1.5rem}
  .sx .rw-ft{padding:8px 12px}
  .sx .tw{overflow:visible}
  .sx table{min-width:0!important;font-size:10px}
  .sx th{padding:6px;font-size:.62rem}
  .sx td{padding:5px 6px}
  .sx small.fx{white-space:normal;font-size:.62rem}
  .sx thead{display:table-header-group}
  .sx tr{break-inside:avoid}
  .sx .bar i{min-width:60px}
}
</style>
<div class="sx">
  <div class="head">
    <div>
      <div class="crumb">Metode SAW · {{ $bulanLabel }}</div>
      <h1>Perankingan Pelanggan Terbaik</h1>
    </div>
    <div class="acts">
      <a class="btn2 pri" href="{{ route('spk', ['bulan' => $bulanDipilih, 'hitung' => 1, 'q' => $q ?: null]) }}"><svg class="ic" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2.5"/><rect x="7.5" y="5.5" width="9" height="4" rx="1"/><path d="M8 13.5h.01M12 13.5h.01M16 13.5h.01M8 17.5h.01M12 17.5h.01M16 17.5h.01" stroke-width="2.6"/></svg> Hitung SAW</a>
      <button type="button" class="btn2" onclick="window.print()"><svg class="ic" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 9V3h10v6"/><rect x="3" y="9" width="18" height="9" rx="2"/><rect x="7" y="14" width="10" height="7" rx="1" fill="#fff"/><path d="M17 12h.01" stroke-width="2.6"/></svg> Cetak</button>
    </div>
  </div>

  <div class="hsl">
    <div class="card2">
      <div class="sum">
        <span class="ico">★</span>
        <div>
          <small>Pelanggan terbaik</small>
          <b>{{ $tampil ? $juara->nama : 'Belum ada hasil' }}</b>
          <small>{{ $tampil ? 'Nilai akhir ' . $f4($juara->skor) . ' · diskon ' . $diskonList[0] . '% untuk ' . $bulanBerikut : 'Klik Hitung SAW untuk mendapatkan ranking.' }}</small>
        </div>
      </div>
    </div>

    <div class="card2">
      <form method="GET" class="flt">
        <input type="hidden" name="hitung" value="{{ $hitung ? 1 : 0 }}">
        <div class="row"><b>Filter</b><a class="reset" href="{{ route('spk') }}">Reset</a></div>
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama pelanggan" aria-label="Cari nama pelanggan">
        <select name="bulan" aria-label="Pilih bulan" onchange="this.form.submit()">@foreach ($daftarBulan as $nilai => $label)<option value="{{ $nilai }}" @selected($nilai === $bulanDipilih)>{{ $label }}</option>@endforeach</select>
        <noscript><button type="submit">Terapkan</button></noscript>
      </form>
    </div>
  </div>

  @if ($tampil)
    <div class="reward-grid">
      @foreach ($top3 as $i => $p)
        <div class="rw t{{ $i + 1 }}">
          <div class="rw-hd">
            <span class="rw-rk">{{ $i + 1 }}</span>
            <div class="rw-nm"><small>Peringkat {{ $i + 1 }}</small><b>{{ $p->nama }}</b></div>
            <span class="rw-pct">{{ $diskonList[$i] }}<em>%</em></span>
          </div>
          <div class="rw-ft">
            <span>Diskon order {{ $bulanBerikut }}</span>
            <span class="rw-hg"><s>Rp 100.000</s> <b>Rp {{ number_format(100000 * (100 - $diskonList[$i]) / 100, 0, ',', '.') }}</b></span>
          </div>
        </div>
      @endforeach
    </div>
  @endif

  <div class="card2">
    <div class="hd"><div><h2>Daftar Ranking</h2><p class="d">Total: {{ $tampil ? $top3->count() : 0 }} pelanggan (3 terbaik dari {{ $tampil ? $peringkat->count() : 0 }} yang dinilai)</p></div>
      <span class="chip">Urut berdasarkan nilai akhir</span></div>
    <div class="tw"><table>
      <thead><tr><th>Rank</th><th>Nama</th><th>Nilai Akhir</th><th>Hadiah</th></tr></thead>
      <tbody>
      @if (!$tampil)
        <tr><td colspan="4"><p class="kosong">
          @if ($hitung)Belum ada order lunas di {{ $bulanLabel }}. Tambahkan order di Dashboard dan selesaikan pembayarannya.
          @else Belum ada hasil. Klik <b>Hitung SAW</b> untuk membuat ranking.@endif
        </p></td></tr>
      @else
        @php $ada = false; @endphp
        @foreach ($top3 as $i => $p)
          @continue(!$cocok($p->nama))
          @php $ada = true; @endphp
          <tr class="{{ $i == 0 ? 'win' : '' }}">
            <td><span class="rk r{{ $i + 1 }}">{{ $i + 1 }}</span></td>
            <td class="nm"><b>{{ $p->nama }}</b><small>{{ $p->frekuensi }} kali · {{ $p->kuantitas }} · {{ $rp($p->total) }}</small></td>
            <td><div class="bar"><i><span style="width:{{ round($p->skor * 100) }}%"></span></i><b>{{ $f4($p->skor) }}</b></div></td>
            <td><span class="chip gold">Diskon {{ $diskonList[$i] }}%</span></td>
          </tr>
        @endforeach
        @unless ($ada)<tr><td colspan="4"><p class="kosong">Tidak ada pelanggan 3 besar dengan nama "{{ $q }}".</p></td></tr>@endunless
      @endif
      </tbody></table></div>
    @if ($tampil)<p class="catatan">Jika nilai Vi sama, urutan ditentukan oleh total pembayaran (C3), lalu frekuensi transaksi (C1).</p>@endif
  </div>

  @if ($tampil)
    <div class="card2" id="detail">
      <div class="hd"><div><h2>Tabel Perhitungan SAW</h2><p class="d">Seluruh {{ $hasil->count() }} pelanggan pada {{ $bulanLabel }}: skor 1 sampai 5, normalisasi (r), dan nilai preferensi (Vi).</p></div></div>
      <div class="tw"><table style="min-width:980px">
        <thead><tr><th>#</th><th>Pelanggan</th><th>C1 Frekuensi Transaksi</th><th>C2 Kuantitas Muatan</th><th>C3 Total Pembayaran</th><th>r1</th><th>r2</th><th>r3</th><th>Nilai (Vi)</th></tr></thead><tbody>
        @foreach ($hasil as $h)
          @continue(!$cocok($h['nama']))
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td class="nm"><b>{{ $h['nama'] }}</b><small>{{ $h['kode'] }}</small></td>
            <td>{{ $h['frekuensi'] }} kali<span class="sk {{ $h['nilai'][0] == 5 ? 's5' : ($h['nilai'][0] == 1 ? 's1' : '') }}">{{ $h['nilai'][0] }}</span></td>
            <td>{{ $h['kuantitas'] }}<span class="sk {{ $h['nilai'][1] == 5 ? 's5' : ($h['nilai'][1] == 1 ? 's1' : '') }}">{{ $h['nilai'][1] }}</span></td>
            <td>{{ $rp($h['total']) }}<span class="sk {{ $h['nilai'][2] == 5 ? 's5' : ($h['nilai'][2] == 1 ? 's1' : '') }}">{{ $h['nilai'][2] }}</span></td>
            <td>{{ $f4($h['r'][0]) }}</td><td>{{ $f4($h['r'][1]) }}</td><td>{{ $f4($h['r'][2]) }}</td>
            <td><b>{{ $f4($h['vi']) }}</b><small class="fx">({{ $f2($h['r'][0]) }}×{{ $f2($bobot[0]) }})+({{ $f2($h['r'][1]) }}×{{ $f2($bobot[1]) }})+({{ $f2($h['r'][2]) }}×{{ $f2($bobot[2]) }})</small></td>
          </tr>
        @endforeach
       
        </tbody></table></div>
      <p class="rumus-s">Angka di kotak kecil adalah skor 1 sampai 5. Normalisasi: r<sub>ij</sub> = skor / Max<sub>j</sub>. Nilai preferensi: V<sub>i</sub> = Σ (w<sub>j</sub> × r<sub>ij</sub>), dengan w1 = {{ $f2($bobot[0]) }}, w2 = {{ $f2($bobot[1]) }}, w3 = {{ $f2($bobot[2]) }}.</p>
    </div>
  @endif
</div>
@endsection
