@extends('layouts.app')
@section('judul', 'Dashboard')
@section('isi')
@include('spk._style')
@php
  $rp = fn ($x) => 'Rp ' . number_format($x, 0, ',', '.');
  $filterAktif = $q !== '' || $proses !== '';
  $terbaik = app(\App\Services\SpkService::class)->terbaikBulanLalu();
@endphp
<style>
.ord th,.ord td{padding:10px 6px;vertical-align:top}
.ord td:nth-child(2),.ord td:nth-child(5){white-space:nowrap}
.ord .s{display:block;font-size:.78rem;color:#7d97ac;font-weight:400}
.ord .mini{padding:6px 12px;font-size:.82rem;line-height:1.2;border-radius:10px;white-space:nowrap}
.tag.pr-diterima{background:#eef3f8;color:#5b7a93}
.tag.pr-dicuci{background:#e6f3fc;color:#1d7fd1}
.tag.pr-selesai{background:#fff1cf;color:#9a6500}
.tag.pr-diambil{background:#d9f3ea;color:#127a55}

.stat-strip{display:grid;grid-template-columns:repeat(4,1fr);background:#fff;border:1px solid #e3eef8;border-radius:18px;margin:16px 0;overflow:hidden}
.stat-strip .st{display:flex;align-items:center;gap:14px;padding:18px 20px;min-width:0}
.stat-strip .st+.st{border-left:1px solid #edf3f8}
.stat-strip .ic{flex:none;width:44px;height:44px;border-radius:13px;display:grid;place-items:center}
.stat-strip .ic.biru{background:#e3f1fc;color:#1d7fd1}.stat-strip .ic.tosca{background:#dff5f4;color:#0e8f93}.stat-strip .ic.hijau{background:#e0f5ea;color:#16995f}.stat-strip .ic.ungu{background:#ece9fb;color:#5b4bc4}
.stat-strip .tx{min-width:0}
.stat-strip .lbl{display:block;color:#5b7a93;font-size:.82rem;font-weight:600}
.stat-strip b{display:block;font-size:1.4rem;font-weight:800;color:#0f3552;line-height:1.25;white-space:nowrap}
.stat-strip small{display:block;color:#7d97ac;font-size:.78rem;margin-top:1px}
@media(max-width:1000px){.stat-strip{grid-template-columns:1fr 1fr}.stat-strip .st:nth-child(3){border-left:0}.stat-strip .st:nth-child(n+3){border-top:1px solid #edf3f8}}
@media(max-width:520px){.stat-strip{grid-template-columns:1fr}.stat-strip .st{border-left:0!important}.stat-strip .st+.st{border-top:1px solid #edf3f8}}
.sx .alur{list-style:none;margin:20px 0 0;padding:16px 0 0;border-top:1px solid var(--line);display:grid;grid-template-columns:repeat(5,1fr);gap:12px}
.sx .alur li{display:flex;gap:10px;align-items:flex-start;min-width:0}
.sx .alur .n{flex:none;width:24px;height:24px;border-radius:50%;background:var(--blue);color:#fff;font-weight:800;font-size:.76rem;display:grid;place-items:center}
.sx .alur b{display:block;font-size:.86rem}
.sx .alur small{display:block;color:var(--muted);font-size:.78rem;overflow-wrap:anywhere}
@media(max-width:900px){.sx .alur{grid-template-columns:1fr 1fr}}
.sx .krit{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:16px;padding-top:14px;border-top:1px solid var(--line)}
.sx .krit .kt{font-size:.8rem;font-weight:700;color:var(--muted);margin-right:2px}
.sx .krit .lnk{margin-left:auto}

/* Link Order baru disamakan dengan 'Lihat kriteria' */
.lnk-biru{color:#1e7fd6;font-weight:700;font-size:.86rem;text-decoration:none;white-space:nowrap}
.lnk-biru:hover{text-decoration:underline}

/* ===== Rapikan HANYA Daftar order ===== */
.dl .of-filter{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin:12px 0 10px}
.dl .of-filter input[type=search]{flex:0 1 320px;min-width:180px}
.dl .of-filter select{flex:0 0 190px;min-width:150px}
.dl .of-filter .btn{flex:0 0 auto}
.dl .info-hal{margin:0 0 8px!important;font-size:.88rem}
.dl .ord{width:100%;border-collapse:separate;border-spacing:0;font-size:.92rem}
.dl .ord thead th{font-size:.7rem;letter-spacing:.06em;text-transform:uppercase;color:#6f8aa0;background:#f3f9fd;padding:9px 10px;text-align:left;white-space:nowrap}
.dl .ord thead th:first-child{border-radius:12px 0 0 12px}
.dl .ord thead th:last-child{border-radius:0 12px 12px 0}
.dl .ord td{padding:9px 10px;vertical-align:middle;border-bottom:1px solid #eef4f9}
.dl .ord tbody tr:last-child td{border-bottom:0}
.dl .ord tbody tr:hover td{background:#fafdff}
.dl .ord td:first-child{width:36px;color:#8aa3b6}
.dl .ord td:nth-child(5){font-weight:700;color:#0f3552}
.dl .ord .s{font-size:.74rem;margin-top:0}
.dl .ord .s.dk{color:#127a55;font-weight:700}
.dl .ord td .tag{display:inline-block;white-space:nowrap;padding:2px 10px;font-size:.78rem}
.dl .ord .mini{padding:5px 11px;font-size:.8rem}
.dl .proses-cell{display:flex;flex-direction:column;align-items:flex-start;gap:6px}
.dl .proses-cell form{margin:0}
.dl .aksi{display:flex;gap:6px;flex-wrap:nowrap;align-items:center}
.dl .aksi form{margin:0}
.dl .aksi input[type=number]{width:104px}
.dl .ord td:last-child{white-space:nowrap}
</style>

<div class="stat-strip">
  <div class="st">
    <span class="ic biru"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg></span>
    <div class="tx"><span class="lbl">Order bulan ini</span><b>{{ $stat['order_bulan'] }}</b><small>Hari ini {{ $stat['order_hari_ini'] }} order</small></div>
  </div>
  <div class="st">
    <span class="ic tosca"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="13" rx="2"/><path d="M2 10h20"/><path d="M6 15h4"/></svg></span>
    <div class="tx"><span class="lbl">Pendapatan bulan ini</span><b>{{ $rp($stat['pendapatan_bulan']) }}</b><small>Hari ini {{ $rp($stat['pendapatan_hari_ini']) }}</small></div>
  </div>
  <div class="st">
    <span class="ic hijau"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><path d="M7.5 7.5h.01"/></svg></span>
    <div class="tx"><span class="lbl">Diskon pelanggan terbaik</span><b>{{ $rp($stat['diskon_bulan']) }}</b><small>{{ $stat['order_diskon_bulan'] > 0 ? $stat['order_diskon_bulan'] . ' order dapat potongan' : 'Belum ada yang terpakai' }}</small></div>
  </div>
  <div class="st">
    <span class="ic ungu"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9"/><path d="M16 3.1a4 4 0 0 1 0 7.8"/></svg></span>
    <div class="tx"><span class="lbl">Pelanggan aktif</span><b>{{ $stat['pelanggan_aktif'] }}</b><small>dari {{ $stat['pelanggan_total'] }} pelanggan terdaftar</small></div>
  </div>
</div>

@php
  $svc = app(\App\Services\SpkService::class);
  $ymT = $svc->bulanTerakhir();
  // Penerima diskon = 3 terbaik BULAN LALU. Kalau bulan lalu belum ada order lunas, tampilkan bulan terbaru tanpa diskon.
  $bulanAcuan = $terbaik['bulan'] ?? $ymT;
  $rk = $bulanAcuan ? $svc->urutkan($svc->hitung($bulanAcuan)) : collect();
  $wB = \App\Services\SpkService::W;
  $wn = ['C1 Frekuensi', 'C2 Kuantitas', 'C3 Total Bayar'];
  $dapatDiskon = (bool) $terbaik;
  $langkah = [
    ['Order masuk', $stat['order'] . ' order'],
    ['Pembayaran lunas', $rk->sum('frekuensi') . ' order lunas'],
    ['Penilaian SAW', $rk->count() . ' pelanggan'],
    ['Pelanggan terbaik', $rk->isNotEmpty() ? $rk->first()['nama'] : 'Belum ada'],
    ['Hadiah diskon', $dapatDiskon ? '20% / 15% / 10%' : 'Belum ada'],
  ];
@endphp
<div class="sx emb">
  <div class="card2">
    <div class="hd"><div><h2>Pelanggan Terbaik · Metode SAW</h2><p class="d">Tiga nilai tertinggi{{ $bulanAcuan ? ' · ' . $svc->label($bulanAcuan) : '' }}@if ($dapatDiskon) · hadiah berlaku {{ $terbaik['bulanIni'] }}@endif</p></div><a class="lnk" href="{{ route('spk', $bulanAcuan ? ['bulan' => $bulanAcuan, 'hitung' => 1] : []) }}">Lihat perankingan ›</a></div>
    @if ($rk->isEmpty())
      <p class="kosong">Belum ada order lunas untuk dinilai.</p>
    @else
      <div class="pod">
        @foreach ([1, 0, 2] as $idx)
          @if (isset($rk[$idx]))
            @php $h = $rk[$idx]; @endphp
            <div class="pc p{{ $idx + 1 }}">
              <span class="rk r{{ $idx + 1 }}">{{ $idx + 1 }}</span>
              <b class="pn">{{ $h['nama'] }}</b>
              <span class="pv">{{ number_format($h['vi'], 4, ',', '.') }}</span>
              <small>{{ $h['frekuensi'] }} kali · {{ $h['kuantitas'] }}</small>
              @if ($dapatDiskon)<span class="chip gold">Diskon {{ \App\Services\SpkService::diskonPeringkat($idx + 1) }}%</span>@endif
            </div>
          @endif
        @endforeach
      </div>
    @endif

    <ol class="alur">
      @foreach ($langkah as $n => $lg)
        <li><span class="n">{{ $n + 1 }}</span><div><b>{{ $lg[0] }}</b><small>{{ $lg[1] }}</small></div></li>
      @endforeach
    </ol>

    <div class="krit">
      <span class="kt">Kriteria</span>
      @foreach ($wB as $j => $x)<span class="chip kode">{{ $wn[$j] }} {{ round($x * 100) }}%</span>@endforeach
      <a class="lnk" href="{{ route('spk.kriteria') }}">Lihat kriteria ›</a>
    </div>
  </div>
</div>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:baseline;gap:10px;margin-bottom:10px"><h3 style="margin:0">Order baru</h3><a class="lnk-biru" href="{{ route('pelanggan') }}">Kelola data pelanggan ›</a></div>
  <form method="post" action="{{ route('orders.store') }}" class="row">@csrf
    <select name="pelanggan_id" id="pilih-pelanggan" aria-label="Pelanggan" required>
      <option value="" disabled @selected(!old('pelanggan_id'))>Pilih pelanggan</option>
      @foreach($pelanggans as $pl)<option value="{{ $pl->id }}" @selected((string) old('pelanggan_id') === (string) $pl->id)>{{ $pl->nama }}{{ $pl->telepon ? ' · ' . $pl->telepon : '' }}</option>@endforeach
      <option value="baru" @selected(old('pelanggan_id') === 'baru')>+ Pelanggan baru…</option>
    </select>
    <span id="baru-fields" class="row" style="display:none;flex-wrap:wrap;gap:8px">
      <input name="nama_baru" value="{{ old('nama_baru') }}" placeholder="Nama pelanggan baru" minlength="2" maxlength="60">
      <input name="telepon_baru" value="{{ old('telepon_baru') }}" placeholder="No. HP (08…)" inputmode="tel" maxlength="16">
    </span>
    <select name="paket_id" aria-label="Paket">@foreach($pakets->groupBy('kategori') as $k => $list)<optgroup label="{{ \App\Models\Paket::KATEGORI[$k] }}">@foreach($list as $p)<option value="{{ $p->id }}" @selected((string) old('paket_id') === (string) $p->id)>{{ $p->nama }} (Rp {{ number_format($p->tarif,0,',','.') }}/{{ $p->satuan }})</option>@endforeach</optgroup>@endforeach</select>
    <input type="number" name="jumlah" min="1" step="1" value="{{ old('jumlah') }}" placeholder="Berat atau jumlah" required>
    <button class="btn">Tambah order</button>
  </form>
  <p id="hint-diskon" style="display:none;margin:10px 0 0;padding:8px 14px;border-radius:12px;background:#fff8e1;color:#7a5a00;font-weight:600"></p>
  <script>
  (function () {
    var pilih = document.getElementById('pilih-pelanggan'), baru = document.getElementById('baru-fields');
    function ubah() {
      var on = pilih.value === 'baru';
      baru.style.display = on ? 'flex' : 'none';
      baru.querySelectorAll('input').forEach(function (i) { i.required = on; });
    }
    pilih.addEventListener('change', ubah); ubah();
  })();
  </script>
  <script>
  (function () {
    var top = @json($terbaik['top'] ?? []);
    var pilih = document.getElementById('pilih-pelanggan'), h = document.getElementById('hint-diskon');
    if (!top.length) return;
    function cek() {
      var o = pilih.options[pilih.selectedIndex], t = o ? o.text.split(' \u00b7 ')[0].trim().toLowerCase() : '';
      var m = top.filter(function (x) { return x.nama.toLowerCase() === t; })[0];
      if (m) { h.style.display = 'block'; h.textContent = m.nama + ' adalah pelanggan terbaik peringkat ' + m.peringkat + ' bulan lalu. Diskon ' + m.diskon + '% akan dipotong otomatis dari total order ini.'; }
      else { h.style.display = 'none'; }
    }
    pilih.addEventListener('change', cek); cek();
  })();
  </script>
</div>

<div class="card dl"><h3>Daftar order</h3>
  <form method="get" action="{{ route('orders') }}" class="of-filter">
    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, no. HP, atau paket" aria-label="Cari order">
    <select name="proses" aria-label="Filter proses cucian" onchange="this.form.submit()">
      <option value="">Semua proses</option>
      @foreach(\App\Models\Order::PROSES as $pr)<option value="{{ $pr }}" @selected($proses === $pr)>{{ $pr }}</option>@endforeach
    </select>
    <button class="btn">Cari</button>
    @if($filterAktif)<a class="btn out" href="{{ route('orders') }}">Reset</a>@endif
  </form>
  @php
    // jumlah data sudah ada di nomor halaman, jadi hanya ditulis bila tidak ada nomor halaman atau sedang memfilter
    $ket = [];
    if (!$orders->hasPages()) { $ket[] = $orders->total() . ' order'; }
    if ($q !== '') { $ket[] = 'hasil untuk "' . $q . '"'; }
    if ($proses !== '') { $ket[] = 'proses ' . $proses; }
  @endphp
  @if($orders->total() > 0 && $ket)
    <p class="mute info-hal">{{ implode(' · ', $ket) }}</p>
  @endif
  <div class="tw"><table class="ord">
  <thead><tr><th>No</th><th>Tanggal</th><th>Pelanggan</th><th>Paket</th><th>Total</th><th>Pembayaran</th><th>Proses</th><th>Aksi</th></tr></thead>
  <tbody>@forelse($orders as $i => $o)
    <tr><td>{{ $orders->firstItem() + $i }}</td>
    <td><b>{{ $o->tanggal->format('d/m/Y') }}</b>{{-- <span class="s">Estimasi {{ $o->estimasiLabel() }}</span> --}}</td>
    <td>{{ $o->pelanggan }}@if($o->dataPelanggan?->telepon)<span class="s">{{ $o->dataPelanggan->telepon }}</span>@endif</td>
    <td>{{ $o->paket->nama }}<span class="s">{{ $o->jumlah }} {{ $o->paket->satuan }}</span></td>
    <td>Rp {{ number_format($o->total,0,',','.') }}@if($o->diskon_persen > 0)<span class="s dk">Diskon {{ $o->diskon_persen }}% · −Rp {{ number_format($o->diskon_nominal,0,',','.') }}</span>@endif</td>
    <td><span class="tag {{ $o->status === 'Sukses' ? 'ok' : '' }}">{{ $o->status }}</span></td>
    <td><div class="proses-cell"><span class="tag pr-{{ strtolower($o->proses) }}">{{ $o->proses }}</span>
      @if($o->prosesBerikut())
        <form method="post" action="{{ route('orders.proses', $o) }}">@csrf
          <input type="hidden" name="ke" value="{{ $o->prosesBerikut() }}">
          <button class="btn out mini">→ {{ $o->prosesBerikut() }}</button></form>
      @endif</div></td>
    <td>@if($o->status === 'Pending')<form method="post" action="{{ route('orders.bayar', $o) }}" class="aksi">@csrf
      <input type="number" name="nominal" min="1" step="1" placeholder="Nominal" required><button class="btn mini">Bayar</button></form>
    @else
      <div class="aksi">
        <a class="btn out mini" href="{{ route('orders.nota', $o) }}" target="_blank" rel="noopener">Cetak nota</a>
        <form method="post" action="{{ route('orders.hapus', $o) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus order ' . $o->pelanggan . ' (' . $o->paket->nama . ')? Data laporan ikut berubah.') }})">@csrf
          <input type="hidden" name="q" value="{{ $q }}"><input type="hidden" name="proses" value="{{ $proses }}">
          <button class="btn out mini" style="color:#c0392b;border-color:#e8b4ae">Hapus</button></form>
      </div>
    @endif</td></tr>
  @empty
    <tr><td colspan="8" class="mute" style="text-align:center;padding:22px">@if($filterAktif)Tidak ada order yang cocok dengan pencarian atau filter.@else Belum ada order.@endif</td></tr>
  @endforelse</tbody></table></div>
  {{ $orders->links('partials.paginasi') }}
</div>

@endsection