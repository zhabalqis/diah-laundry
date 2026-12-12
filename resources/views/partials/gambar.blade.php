@php
  $slug = \Illuminate\Support\Str::slug($p->nama);
  $file = 'images/paket/' . $slug . '.svg';
  $punya = file_exists(public_path($file));

  $n = mb_strtolower($p->nama);
  $img = $p->kategori === 'komplit' ? 'cuci_komplit.png' : ($p->kategori === 'dry_clean' ? 'dry_clean.png'
      : (str_contains($n, 'kemeja') ? 'kemeja.png' : (str_contains($n, 'kaos') ? 'kaos.png' : (str_contains($n, 'celana') ? 'celana.png' : null))));
@endphp
<div class="art2">
@if($punya)
  <img src="{{ asset($file) }}" alt="{{ $p->nama }}" loading="lazy">
@elseif($img)
  <img src="{{ asset('img/' . $img) }}" alt="{{ $p->nama }}" loading="lazy">
@else
  <svg viewBox="0 0 160 110" role="img" aria-label="{{ $p->nama }}"><rect width="160" height="110" fill="#e6f3fc"/>
  <circle cx="128" cy="24" r="8" fill="none" stroke="#7cc4ef" stroke-width="3"/><circle cx="32" cy="28" r="5" fill="#bfe3f8"/>
  <rect x="34" y="66" width="92" height="24" rx="8" fill="#1d7fd1"/><rect x="40" y="46" width="80" height="24" rx="8" fill="#5aaee8"/><rect x="46" y="28" width="68" height="22" rx="8" fill="#a9d6f5"/>
  <path d="M40 78h80" stroke="#cfe8fb" stroke-width="3" stroke-dasharray="6 6"/></svg>
@endif
</div>