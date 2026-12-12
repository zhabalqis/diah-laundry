@extends('layouts.app')
@section('judul', 'Daftar Harga')
@section('isi')
<style>
.pkx{--navy:#0f3552;--blue:#1d7fd1;--line:#e3edf5;--muted:#6b8499;padding:6px 0 48px;color:var(--navy)}
.pkx *{box-sizing:border-box}
.pkx h2{display:flex;align-items:center;gap:10px;margin:38px 0 16px;font-size:1.15rem;font-weight:800;letter-spacing:-.01em}
.pkx h2::before{content:"";width:5px;height:20px;border-radius:3px;background:linear-gradient(180deg,var(--blue),#2ec4c6);flex:none}
.pkx h2::after{content:"";flex:1;height:1px;background:var(--line)}
.pkx>section:first-child h2{margin-top:10px}

.pkx .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;align-items:stretch}
.pkx .grid>.pk{background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden;display:flex;flex-direction:column;height:100%;margin:0!important;transform:none!important;box-shadow:none!important;animation:none!important;transition:none!important}
.pkx .grid>.pk:hover{transform:none!important;box-shadow:none!important}
.pkx .grid>.pk.edit{border-color:var(--blue)}
.pkx .pk .art2{box-sizing:border-box;height:160px!important;width:100%!important;aspect-ratio:auto!important;margin:0!important;padding:10px!important;overflow:hidden;background:#fff!important;box-shadow:none!important;border:0!important;border-radius:0!important;flex:none;display:flex!important;align-items:center;justify-content:center}
.pkx .pk .art2 img,.pkx .pk .art2 svg{background:transparent!important;box-shadow:none!important;width:100%!important;height:100%!important;max-width:100%!important;max-height:100%!important;object-fit:contain!important;object-position:center!important;display:block;margin:0!important;border-radius:0!important;transform:none!important}
.pkx .pk .bd{background:#fff;padding:16px 18px 18px;display:flex;flex-direction:column;flex:1;justify-content:flex-end}

.pkx .pk h3{margin:0 0 12px;font-size:1.02rem;line-height:1.35;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pkx .baris{display:flex;align-items:center;justify-content:space-between;gap:10px;padding-top:12px;border-top:1px solid #edf3f8}
.pkx .ik{display:flex;align-items:center;gap:8px;flex:none;margin:0!important;padding:0!important}
.pkx .ik form{margin:0!important;padding:0!important;display:flex;align-items:center;border:0;background:none}
.pkx .ib{width:36px!important;height:36px!important;border:0;border-radius:10px;display:grid!important;place-items:center;cursor:pointer;padding:0!important;margin:0!important;flex:none;transition:background .15s,transform .1s}
.pkx .ib.ubah{background:#e3f1fc;color:#1d7fd1}
.pkx .ib.ubah:hover{background:#cfe6f8}
.pkx .ib.del{background:#fde8e8;color:#d64545}
.pkx .ib.del:hover{background:#f9cfcf}
.pkx .ib:active{transform:scale(.94)}
.pkx .ib:focus-visible{outline:2px solid var(--blue);outline-offset:2px}

.pkx .hrg{margin:0;font-size:1.4rem;font-weight:800;color:var(--blue);line-height:1.2;white-space:nowrap}
.pkx .hrg small{font-size:.85rem;font-weight:600;color:var(--muted)}
.pkx .wk{color:var(--muted);font-size:.88rem;margin-top:2px}

.pkx .ef{display:none;margin-top:4px}
.pkx .pk.edit .v{display:none}
.pkx .pk.edit .ef{display:block}
.pkx .pk.edit{border-color:var(--blue)}
.pkx .ef .f{display:grid;grid-template-columns:1fr 1fr;gap:8px;align-items:start}
.pkx .ef label{display:block;margin:0;font-size:.7rem;font-weight:700;color:var(--muted)}
.pkx .ef input{display:block!important;width:100%!important;min-width:0;height:34px!important;min-height:0!important;padding:0 9px!important;margin:3px 0 0!important;font:inherit;font-size:.88rem!important;font-weight:600;line-height:1;color:var(--navy);border:1px solid #cfe0ee!important;border-radius:8px!important;background:#fff;box-shadow:none}
.pkx .ef input:focus{outline:0;border-color:var(--blue)!important;box-shadow:0 0 0 3px #1d7fd122}
.pkx .ef .a{display:flex;gap:8px;margin-top:10px}
.pkx .bt{height:32px;padding:0 16px;border-radius:8px;font:inherit;font-weight:700;font-size:.84rem;cursor:pointer;border:1px solid var(--blue);background:var(--blue);color:#fff;margin:0;line-height:1}
.pkx .bt:hover{background:#176bb3}
.pkx .bt.o{background:#fff;color:var(--muted);border-color:#d3e3ef}
.pkx .bt.o:hover{background:#f3f8fc}

.pkx .tambah-card{margin-top:44px;background:#fff;border:1px solid var(--line);border-radius:16px;padding:20px 22px}
.pkx .tambah-card h3{margin:0 0 14px;font-size:1.05rem}
.pkx .tambah{display:grid;grid-template-columns:1fr 1.4fr 1.3fr 1.5fr auto;gap:10px}
.pkx .tambah>*{min-width:0;width:100%;height:42px;margin:0;padding:0 12px;font:inherit;font-size:.92rem;color:var(--navy);background:#fff;border:1px solid #cfe0ee;border-radius:10px}
.pkx .tambah>input[type=hidden]{display:none}
.pkx .tambah>*:focus{outline:0;border-color:var(--blue);box-shadow:0 0 0 3px #1d7fd122}
.pkx .tambah .btn{width:auto;padding:0 22px;background:var(--blue);border-color:var(--blue);color:#fff;font-weight:700;cursor:pointer;white-space:nowrap}
.pkx .tambah .btn:hover{background:#176bb3}
.pkx .catatan{display:flex;align-items:flex-start;gap:10px;margin:18px 0 0;padding:12px 16px;background:#e9f4fc;border-radius:12px;color:#3d6482;font-size:.9rem;line-height:1.5}
.pkx .catatan svg{flex:none;margin-top:2px;color:var(--blue)}
@media(max-width:1100px){.pkx .tambah{grid-template-columns:1fr 1fr}.pkx .tambah .btn{grid-column:1/-1;width:100%}}
@media(max-width:560px){.pkx .tambah{grid-template-columns:1fr}}
</style>

<div class="pkx">
  @foreach(\App\Models\Paket::KATEGORI as $k => $label)
  <section>
    <h2>{{ $label }}</h2>
    <div class="grid">
    @foreach(($groups[$k] ?? collect()) as $p)
      <article class="pk" id="pk{{ $p->id }}">@include('partials.gambar', ['p' => $p])
        <div class="bd">
          <h3 title="{{ $p->nama }}">{{ $p->nama }}</h3>

          <div class="baris v">
            <div>
              <div class="hrg">Rp {{ number_format($p->tarif,0,',','.') }} <small>/ {{ $p->satuan }}</small></div>
              <div class="wk">Waktu kerja {{ $p->waktu }}</div>
            </div>
            <div class="ik">
              <button type="button" class="ib ubah" data-ubah="{{ $p->id }}" title="Ubah" aria-label="Ubah {{ $p->nama }}">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
              </button>
              <form method="post" action="{{ route('paket.hapus', $p) }}" onsubmit="return confirm('Hapus paket {{ $p->nama }}?')">@csrf
                <button class="ib del" title="Hapus" aria-label="Hapus {{ $p->nama }}">
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/><path d="M19 6l-1 14a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                </button>
              </form>
            </div>
          </div>

          <form class="ef" method="post" action="{{ route('paket.update', $p) }}">@csrf
            <div class="f">
              <label>Harga<input type="number" name="tarif" min="1000" max="1000000" step="500" value="{{ $p->tarif }}" aria-label="Harga" required></label>
              <label>Waktu kerja<input name="waktu" value="{{ $p->waktu }}" aria-label="Waktu kerja" pattern="\d{1,3} ?([Jj]am|[Hh]ari|[Mm]inggu)" title="Contoh: 3 Hari atau 6 Jam" required></label>
            </div>
            <div class="a"><button class="bt">Simpan</button><button type="button" class="bt o" data-batal="{{ $p->id }}">Batal</button></div>
          </form>
        </div>
      </article>
    @endforeach
    </div>
  </section>
  @endforeach

  <div class="tambah-card">
    <h3>Tambah paket baru</h3>
    <form method="post" action="{{ route('paket.store') }}" class="tambah">@csrf<input type="hidden" name="_form" value="baru">
      <select name="kategori" aria-label="Kategori">@foreach(\App\Models\Paket::KATEGORI as $k => $l)<option value="{{ $k }}" @selected(old('_form') === 'baru' && old('kategori') === $k)>{{ $l }}</option>@endforeach</select>
      <input name="nama" value="{{ old('_form') === 'baru' ? old('nama') : '' }}" placeholder="Nama paket (min. 3 huruf)" minlength="3" maxlength="50" required>
      <input type="number" name="tarif" min="1000" max="1000000" step="500" value="{{ old('_form') === 'baru' ? old('tarif') : '' }}" placeholder="Harga (Rp), kelipatan 500" required>
      <input name="waktu" value="{{ old('_form') === 'baru' ? old('waktu') : '' }}" placeholder="Waktu kerja, mis. 2 Hari atau 6 Jam" pattern="\d{1,3} ?([Jj]am|[Hh]ari|[Mm]inggu)" title="Contoh: 3 Hari atau 6 Jam" required>
      <button class="btn">Tambah paket</button>
    </form>
  </div>

  <p class="catatan">
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
    <span>Kalau harga diubah, hanya order baru yang memakai harga itu. Order lama tidak berubah.</span>
  </p>
</div>

<script>
document.addEventListener('click', function (ev) {
  var b = ev.target.closest('[data-ubah],[data-batal]');
  if (!b) return;
  var id = b.dataset.ubah || b.dataset.batal, card = document.getElementById('pk' + id);
  if (!card) return;
  if (b.dataset.ubah) {
    card.classList.add('edit');
    var f = card.querySelector('.ef input'); if (f) f.focus();
  } else {
    card.querySelector('.ef').reset();
    card.classList.remove('edit');
  }
});
</script>
@endsection
