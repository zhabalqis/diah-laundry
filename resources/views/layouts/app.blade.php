<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul') | Diah Laundry</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/favicon.svg') }}">
<link rel="alternate icon" href="{{ asset('favicon.ico') }}">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<style>
nav{box-shadow:0 2px 14px #0b3a5b14}
nav a,nav button{white-space:nowrap}
nav form{margin:0}
.akun{position:relative}
.akun summary{list-style:none;cursor:pointer;display:flex;align-items:center;gap:8px;font-weight:700;color:#0f3552;font-size:.92rem;padding:4px 8px;border-radius:12px;white-space:nowrap}
.akun summary::-webkit-details-marker{display:none}
.akun summary:hover,.akun[open] summary{background:#eef7fd}
.akun summary:focus-visible{outline:3px solid #2ec4c6;outline-offset:2px}
.akun summary i{font-style:normal;width:30px;height:30px;border-radius:50%;background:#1d7fd1;color:#fff;display:grid;place-items:center;font-weight:800;font-size:.9rem}
.akun summary::after{content:"";width:7px;height:7px;border-right:2px solid #5b7a93;border-bottom:2px solid #5b7a93;transform:rotate(45deg);margin:-3px 2px 0 2px}
.akun[open] summary::after{transform:rotate(-135deg);margin-top:3px}
.akun-menu{position:absolute;right:0;top:calc(100% + 12px);min-width:200px;background:#fff;border:1px solid #dbe9f3;border-radius:14px;padding:8px;box-shadow:0 12px 30px #0b3a5b24;z-index:60}
.akun-info{padding:8px 10px 10px;color:#5b7a93;font-size:.82rem;border-bottom:1px solid #edf3f8;margin-bottom:6px}
.akun-info b{display:block;color:#0f3552;font-size:.95rem}
.akun-menu form{margin:0}
.bell{position:relative;margin-left:auto}
.bell+.akun{margin-left:6px}
.bell summary{list-style:none;cursor:pointer;width:44px;height:44px;border-radius:14px;background:#fff;border:1px solid #e1edf6;display:grid;place-items:center;position:relative;transition:background .15s,border-color .15s,box-shadow .15s}
.bell summary::-webkit-details-marker{display:none}
.bell summary:hover{background:#f3f9fe;border-color:#c9e1f3;box-shadow:0 6px 14px -8px #1d7fd1}
.bell[open] summary{background:#e8f3fc;border-color:#bcd9ef}
.bell summary svg{display:block;transform-origin:50% 8%}
.bell summary:hover svg{animation:goyang .6s ease}
@keyframes goyang{0%,100%{transform:rotate(0)}20%{transform:rotate(14deg)}45%{transform:rotate(-11deg)}70%{transform:rotate(6deg)}}
@media(prefers-reduced-motion:reduce){.bell summary:hover svg{animation:none}}
.bell .bdg{position:absolute;top:-5px;right:-5px;min-width:19px;height:19px;padding:0 5px;border-radius:999px;background:#e5484d;color:#fff;font-size:.68rem;font-weight:800;display:grid;place-items:center;border:2px solid #fff;line-height:1}
.bell .bdg[hidden]{display:none}
.bell-menu{position:absolute;right:0;top:calc(100% + 12px);width:340px;max-width:92vw;background:#fff;border:1px solid #dbe9f3;border-radius:14px;box-shadow:0 12px 30px #0b3a5b24;z-index:60;overflow:hidden}
.bell-menu .bh{display:flex;justify-content:space-between;align-items:center;padding:14px 18px 10px;font-weight:800;font-size:1rem;color:#0f3552}
.bell-menu .bh small{font-weight:600;font-size:.76rem;color:#1d7fd1;background:#e8f3fc;border-radius:999px;padding:3px 10px}
.bell-menu .nt{display:flex;align-items:center;gap:12px;padding:11px 18px;text-decoration:none;color:inherit;transition:background .15s}
.bell-menu .nt:hover{background:#f5faff}
.bell-menu .nt .ic{flex:none;width:38px;height:38px;border-radius:50%;display:grid;place-items:center}
.bell-menu .nt .ic.kuning{background:#fff4d6;color:#b77a00}
.bell-menu .nt .ic.tosca{background:#dff5f4;color:#0e8f93}
.bell-menu .nt .ic.hijau{background:#e0f5ea;color:#16995f}
.bell-menu .nt .tx{flex:1;min-width:0}
.bell-menu .nt b{display:block;font-size:.88rem;color:#0f3552;line-height:1.3}
.bell-menu .nt span.s{display:block;margin-top:2px;font-size:.8rem;color:#6b8499;line-height:1.35}
.bell-menu .nt time{flex:none;align-self:flex-start;margin-top:2px;font-size:.72rem;color:#9bb0c1}
.bell-menu .kos{padding:22px 18px 26px;text-align:center;color:#7d97ac;font-size:.88rem}
.bell-menu .bwh{height:8px}
@media(max-width:640px){.bell{position:static}.bell-menu{position:fixed;left:12px;right:12px;top:68px;width:auto;max-width:none}}
.akun-menu button{width:100%;text-align:left;margin:0;border:0;background:none;color:#c0392b;padding:9px 10px;border-radius:10px;font-weight:700;font-size:.92rem;cursor:pointer}
.akun-menu button:hover{background:#fff1ef}
nav .akun{margin-left:14px;padding-left:16px;border-left:1px solid #dbe9f3}
@media(max-width:900px){
  nav .in{justify-content:center}
  nav .in>b{width:100%;justify-content:center;margin:0 0 4px}
  nav .akun{margin-left:0;padding-left:0;border-left:0}
}

/* ===== Layout admin: sidebar + topbar ===== */
.shell{display:flex;min-height:100vh}

/* ---------- Sidebar ---------- */
.sb{width:264px;flex:none;position:sticky;top:0;height:100vh;overflow-y:auto;background:#fff;border-right:1px solid #e3eef8;padding:18px 14px 24px;box-sizing:border-box;scrollbar-width:thin}
.sb-brand{display:block;padding:2px 8px 14px;margin-bottom:4px;border-bottom:1px solid #edf3f8}

/* Judul grup menu */
.sb-sec{display:flex;align-items:center;gap:8px;margin:20px 10px 6px;font-size:.7rem;font-weight:800;letter-spacing:.09em;text-transform:uppercase;color:#8aa3b6}
.sb-sec::after{content:"";flex:1;height:1px;background:#edf3f8}
.sb-brand + .sb-sec{margin-top:14px}

/* Warna per menu (dipakai ikon & penanda aktif) */
.sb .t-biru {--bg:#e3f2fd;--fg:#1d7fd1}
.sb .t-teal {--bg:#dff6f5;--fg:#138a84}
.sb .t-oren {--bg:#fff0dc;--fg:#d9730d}
.sb .t-ungu {--bg:#ece6fb;--fg:#7c5cd6}
.sb .t-hijau{--bg:#e1f6ec;--fg:#16995f}

/* Item menu */
.sb a.mi{position:relative;display:flex;align-items:center;gap:12px;min-height:44px;padding:6px 12px 6px 8px;margin:2px 0;border-radius:12px;color:#3d6079;font-weight:600;font-size:.94rem;text-decoration:none;transition:background .15s,color .15s}
.sb a.mi:hover{background:#f4f9fd;color:#0f3552}
.sb a.mi.on{background:#eaf4fd;color:#0f3552;font-weight:700}
.sb a.mi.on::before{content:"";position:absolute;left:-14px;top:9px;bottom:9px;width:4px;border-radius:0 4px 4px 0;background:var(--fg)}
.sb a.mi:focus-visible,.tb button:focus-visible{outline:3px solid #2ec4c6;outline-offset:2px}

/* Kotak ikon berwarna */
.sb .ic-box{flex:none;width:32px;height:32px;border-radius:10px;display:grid;place-items:center;background:var(--bg);color:var(--fg);transition:background .15s,color .15s}
.sb .ic{flex:none}
.sb a.mi.on .ic-box{background:var(--fg);color:#fff}

/* Langkah SPK (1-2-3) */
.sb .no{flex:none;width:32px;height:32px;border-radius:10px;background:var(--bg);color:var(--fg);display:grid;place-items:center;font-size:.85rem;font-weight:800;transition:background .15s,color .15s}
.sb a.mi.on .no{background:var(--fg);color:#fff}
.sb .alur{margin:0 10px 6px;font-size:.78rem;color:#8aa3b6;line-height:1.4}

/* ---------- Topbar & konten ---------- */
.main{flex:1;min-width:0;display:flex;flex-direction:column}
.tb{position:sticky;top:0;z-index:40;display:flex;align-items:center;gap:14px;background:#fff;box-shadow:0 2px 14px #0b3a5b14;padding:10px 24px}
.tb .burger{border:0;background:#eef7fd;color:#1d7fd1;width:40px;height:40px;border-radius:12px;display:grid;place-items:center;cursor:pointer}
.tb .burger:hover{background:#e0f0fb}
.tb .jdl{flex:1;font-weight:800;color:#0f3552;font-size:1.05rem}
.tb .tgl{color:#5b7a93;font-weight:600;font-size:.88rem;white-space:nowrap}
@media(max-width:700px){.tb .tgl{display:none}}
.main .wrap{width:100%;box-sizing:border-box;flex:1}
.main footer{margin-top:auto}
.sb-back{display:none}
.shell.tutup .sb{display:none}
@media(max-width:900px){
  .sb{position:fixed;left:0;top:0;z-index:70;transform:translateX(-100%);transition:transform .2s;box-shadow:0 0 40px #0b3a5b40}
  .shell.tutup .sb{display:block}
  .shell.buka .sb{transform:none}
  .shell.buka .sb-back{display:block;position:fixed;inset:0;background:#0b3a5b66;z-index:65}
  .sb a.mi.on::before{left:-14px}
  .tb{padding:10px 14px}
}
@media print{.sb,.tb,.sb-back{display:none!important}.shell{display:block}}
</style>
</head>
<body>
@auth
<div class="shell tutup" id="shell">
<script>try { if (!window.matchMedia('(max-width:900px)').matches && localStorage.getItem('sbBuka') === '1') document.getElementById('shell').classList.remove('tutup'); } catch (e) {}</script>
  <aside class="sb noprint" id="sb" aria-label="Menu utama">
    <a class="sb-brand" href="{{ route('orders') }}"><img src="{{ asset('images/logo/logo-navbar.svg') }}" alt="Diah Laundry" style="height:40px;width:auto;display:block"></a>

    <div class="sb-sec">Menu utama</div>
    <a class="mi t-biru {{ request()->routeIs('orders') ? 'on' : '' }}" href="{{ route('orders') }}">
      <span class="ic-box"><svg class="ic" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span>
      Dashboard
    </a>

    <div class="sb-sec">Master data</div>
    <a class="mi t-teal {{ request()->routeIs('pelanggan*') ? 'on' : '' }}" href="{{ route('pelanggan') }}">
      <span class="ic-box"><svg class="ic" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.2a3.2 3.2 0 0 1 0 5.6M18 14.4c2 .7 3 2.5 3 5.6"/></svg></span>
      Data Pelanggan
    </a>
    <a class="mi t-oren {{ request()->routeIs('paket*') ? 'on' : '' }}" href="{{ route('paket') }}">
      <span class="ic-box"><svg class="ic" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.2"/></svg></span>
      Daftar Harga
    </a>

    <div class="sb-sec">Laporan</div>
    <a class="mi t-ungu {{ request()->routeIs('laporan*') ? 'on' : '' }}" href="{{ route('laporan') }}">
      <span class="ic-box"><svg class="ic" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 12h6M9 16h6"/></svg></span>
      Laporan
    </a>

    <div class="sb-sec">Metode SAW</div>
    <a href="{{ route('spk.kriteria') }}" class="mi t-hijau {{ request()->routeIs('spk.kriteria') ? 'on' : '' }}"><span class="no">1</span>Kriteria</a>
    <a href="{{ route('spk.penilaian') }}" class="mi t-hijau {{ request()->routeIs('spk.penilaian') ? 'on' : '' }}"><span class="no">2</span>Penilaian</a>
    <a href="{{ route('spk') }}" class="mi t-hijau {{ request()->routeIs('spk') ? 'on' : '' }}"><span class="no">3</span>Perankingan</a>
  </aside>
  <div class="sb-back" id="sbBack"></div>

  <div class="main">
    <header class="tb noprint">
      <button type="button" class="burger" id="menuBtn" aria-label="Buka atau tutup menu" aria-controls="sb" aria-expanded="true"><svg class="ic" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
      <div class="jdl">@yield('judul')</div>
      <span class="tgl">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</span>
      @php
        $nt = $notif ?? null;
        $nTerbaik = $nt['terbaik'] ?? null;
        $nPending = $nt['pending'] ?? 0;
        $nSiap = $nt['siap'] ?? 0;
        $nPakai = $nt['terpakai'] ?? null;
        $nJml = ($nPending > 0 ? 1 : 0) + ($nSiap > 0 ? 1 : 0) + ($nTerbaik ? 1 : 0) + ($nPakai ? 1 : 0);
        $nSig = md5(implode('|', [$nPending, $nSiap, $nTerbaik['bulan'] ?? '', $nt['jumlahTerpakai'] ?? 0]));
        $nRp = fn ($x) => 'Rp ' . number_format($x, 0, ',', '.');
      @endphp
      <details class="bell" id="bell" data-sig="{{ $nSig }}">
        <summary title="Notifikasi" aria-label="Notifikasi{{ $nJml ? ', ' . $nJml . ' pemberitahuan' : '' }}">
          <svg viewBox="0 0 24 24" width="25" height="25" aria-hidden="true">
            <defs><linearGradient id="gLonceng" x1="5" y1="3" x2="19" y2="19" gradientUnits="userSpaceOnUse"><stop stop-color="#4db3f5"/><stop offset="1" stop-color="#1d7fd1"/></linearGradient></defs>
            <path d="M12 2.4a1.5 1.5 0 0 1 1.5 1.5v.6A6 6 0 0 1 18 10.4V14l1.6 2.4a1 1 0 0 1-.83 1.55H5.23a1 1 0 0 1-.83-1.55L6 14v-3.6a6 6 0 0 1 4.5-5.9v-.6A1.5 1.5 0 0 1 12 2.4z" fill="url(#gLonceng)"/>
            <path d="M9.4 19.3a2.6 2.6 0 0 0 5.2 0z" fill="#ffb703"/>
            <path d="M8.3 10.7A3.8 3.8 0 0 1 10.6 7.3" fill="none" stroke="#fff" stroke-opacity=".65" stroke-width="1.5" stroke-linecap="round"/>
          </svg>
          @if($nJml > 0)<span class="bdg" id="bellBdg">{{ $nJml }}</span>@endif
        </summary>
        <div class="bell-menu">
          <div class="bh">Notifikasi @if($nJml > 0)<small>{{ $nJml }} pemberitahuan</small>@endif</div>
          @if($nPending > 0)
            <a class="nt" href="{{ route('orders') }}">
              <span class="ic kuning"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="13" rx="2"/><path d="M2 10h20"/><path d="M6 15h4"/></svg></span>
              <div class="tx"><b>{{ $nPending }} order belum dibayar</b><span class="s">Tagihan {{ $nRp($nt['pending_total']) }} menunggu pelunasan</span></div>
            </a>
          @endif
          @if($nSiap > 0)
            <a class="nt" href="{{ route('orders') }}">
              <span class="ic tosca"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 7 9 18l-5-5"/></svg></span>
              <div class="tx"><b>{{ $nSiap }} cucian sudah selesai</b><span class="s">Siap diambil oleh pelanggan</span></div>
            </a>
          @endif
          @if($nTerbaik)
            <a class="nt" href="{{ route('spk', ['bulan' => $nTerbaik['bulan'], 'hitung' => 1]) }}">
              <span class="ic hijau"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><path d="M7.5 7.5h.01"/></svg></span>
              <div class="tx"><b>Diskon {{ now()->locale('id')->translatedFormat('F') }} sudah berlaku</b><span class="s">Potongan {{ collect($nTerbaik['top'])->map(fn ($t) => $t['diskon'] . '%')->implode(', ') }} untuk {{ count($nTerbaik['top']) }} pelanggan terbaik {{ $nTerbaik['bulanLabel'] }}</span></div>
            </a>
          @endif
          @if($nPakai)
            <a class="nt" href="{{ route('laporan') }}">
              <span class="ic hijau"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 5 5 19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg></span>
              <div class="tx"><b>{{ $nPakai->pelanggan }} hemat {{ $nRp($nPakai->diskon_nominal) }}</b><span class="s">Memakai diskon {{ $nPakai->diskon_persen }}% untuk {{ $nPakai->paket->nama }}</span></div>
              <time>{{ $nPakai->tanggal->isToday() ? 'Hari ini' : ($nPakai->tanggal->isYesterday() ? 'Kemarin' : $nPakai->tanggal->format('d/m')) }}</time>
            </a>
          @endif
          @if($nJml === 0)
            <div class="kos">Tidak ada notifikasi</div>
          @else
            <div class="bwh"></div>
          @endif
        </div>
      </details>
      <details class="akun">
        <summary title="Akun"><i>{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</i>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 16) }}</summary>
        <div class="akun-menu">
          <div class="akun-info">Login sebagai<b>{{ auth()->user()->name }}</b></div>
          <form method="post" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin keluar?')">@csrf<button>Keluar</button></form>
        </div>
      </details>
    </header>
    <div class="wrap">
      @if(session('ok'))<div class="good">{{ session('ok') }}</div>@endif
      @if($errors->any())<div class="err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
      @yield('isi')
    </div>
    <footer class="noprint">Diah Laundry</footer>
  </div>
</div>
@else
<nav class="noprint"><div class="in">
  <b><img src="{{ asset('images/logo/logo-navbar.svg') }}" alt="Diah Laundry" style="height:40px;width:auto;display:block"></b>
  <a href="{{ url('/') }}#layanan">Layanan</a><a href="{{ url('/') }}#harga">Harga</a><a href="{{ route('login') }}" class="cta">Masuk</a>
</div></nav>
<div class="wrap">
  @if(session('ok'))<div class="good">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  @yield('isi')
</div>
<footer class="noprint">Diah Laundry</footer>
@endauth
<script>
document.addEventListener('click', function (e) {
  document.querySelectorAll('.akun[open],.bell[open]').forEach(function (d) { if (!d.contains(e.target)) d.removeAttribute('open'); });
});
document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') {
    document.querySelectorAll('.akun[open],.bell[open]').forEach(function (d) { d.removeAttribute('open'); });
    var s = document.getElementById('shell'); if (s) s.classList.remove('buka');
  }
});
(function () {
  var s = document.getElementById('shell'), b = document.getElementById('menuBtn'), k = document.getElementById('sbBack');
  if (!s || !b) return;
  function hp() { return window.matchMedia('(max-width:900px)').matches; }
  function tampil() { return hp() ? s.classList.contains('buka') : !s.classList.contains('tutup'); }
  function sinkron() { b.setAttribute('aria-expanded', tampil() ? 'true' : 'false'); }
  b.addEventListener('click', function () {
    if (hp()) { s.classList.toggle('buka'); }
    else {
      s.classList.toggle('tutup');
      try { localStorage.setItem('sbBuka', s.classList.contains('tutup') ? '0' : '1'); } catch (e) {}
    }
    sinkron();
  });
  if (k) k.addEventListener('click', function () { s.classList.remove('buka'); sinkron(); });
  window.addEventListener('resize', sinkron); sinkron();
})();
(function () {
  var b = document.getElementById('bell'), bd = document.getElementById('bellBdg');
  if (!b || !bd) return;
  var sig = b.dataset.sig;
  try { if (localStorage.getItem('notifBaca') === sig) bd.hidden = true; } catch (e) {}
  b.addEventListener('toggle', function () {
    if (!b.open) return;
    bd.hidden = true;
    try { localStorage.setItem('notifBaca', sig); } catch (e) {}
  });
})();
</script>
</body>
</html>
