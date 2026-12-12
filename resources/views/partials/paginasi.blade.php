@if ($paginator->hasPages())
@php
  $cur = $paginator->currentPage();
  $last = $paginator->lastPage();
  // Ringkas: halaman pertama, terakhir, dan yang di sekitar halaman aktif (contoh: 1 … 4 5 6 … 18)
  $nomor = collect([1, $cur - 1, $cur, $cur + 1, $last])->filter(fn ($p) => $p >= 1 && $p <= $last)->unique()->sort()->values();
  $tampil = [];
  $sebelum = null;
  foreach ($nomor as $p) {
      if ($sebelum !== null && $p - $sebelum === 2) { $tampil[] = $sebelum + 1; }   // celah satu halaman: tampilkan angkanya
      elseif ($sebelum !== null && $p - $sebelum > 2) { $tampil[] = '…'; }
      $tampil[] = $p;
      $sebelum = $p;
  }
  $dari = ($cur - 1) * $paginator->perPage() + 1;
  $sampai = min($cur * $paginator->perPage(), $paginator->total());
@endphp
{{-- memakai div (bukan nav) supaya tidak ikut gaya garis/bayangan milik <nav> bawaan template --}}
<div class="pg noprint" role="navigation" aria-label="Navigasi halaman">
<style>
.pg{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;margin:24px 0 6px;padding:0;border:0;background:none;box-shadow:none;position:static;height:auto}
.pg .info{color:#6b8499;font-size:.88rem}
.pg .info b{color:#0f3552;font-weight:700}
.pg .pager{display:inline-flex;align-items:center;gap:4px;padding:5px;background:#f4f9fd;border:1px solid #e3eef8;border-radius:999px}
.pg .pager a,.pg .pager .pb{min-width:36px;height:36px;padding:0 10px;display:inline-flex;align-items:center;justify-content:center;gap:6px;border:0;border-radius:999px;background:transparent;color:#4b6a82;font-weight:700;font-size:.88rem;line-height:1;text-decoration:none;transition:background .15s,color .15s,box-shadow .15s}
.pg .pager a:hover{background:#e3f1fc;color:#1d7fd1}
.pg .pager .pb.on{background:#1d7fd1;color:#fff;box-shadow:0 6px 14px -6px #1d7fd1}
.pg .pager .pb.off{opacity:.4;cursor:default}
.pg .pager .lr{padding:0 14px}
.pg .pager .dot{min-width:22px;text-align:center;color:#9bb0c1;font-weight:700}
.pg svg{flex:none}
@media(max-width:640px){.pg{justify-content:center}.pg .info{width:100%;text-align:center}.pg .pager .n,.pg .pager .dot{display:none}.pg .pager .lr span{display:none}.pg .pager .lr{padding:0 12px}}
</style>
<span class="info"><b>{{ $dari }}–{{ $sampai }}</b> dari <b>{{ $paginator->total() }}</b> data · Halaman <b>{{ $cur }}</b> dari {{ $last }}</span>
<div class="pager">
  @if ($paginator->onFirstPage())
    <span class="pb lr off"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg><span>Sebelumnya</span></span>
  @else
    <a class="lr" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg><span>Sebelumnya</span></a>
  @endif
  @foreach ($tampil as $p)
    @if ($p === '…')<span class="dot">…</span>
    @elseif ($p === $cur)<span class="pb on n" aria-current="page">{{ $p }}</span>
    @else<a class="n" href="{{ $paginator->url($p) }}" aria-label="Halaman {{ $p }}">{{ $p }}</a>@endif
  @endforeach
  @if ($paginator->hasMorePages())
    <a class="lr" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"><span>Berikutnya</span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
  @else
    <span class="pb lr off"><span>Berikutnya</span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></span>
  @endif
</div>
</div>
@endif
