@extends('layouts.app')
@section('judul', 'Data Pelanggan')
@section('isi')
<style>
.pf{display:grid;grid-template-columns:1fr 1fr 1.3fr auto;gap:14px;align-items:end;margin-top:12px}
.pf .btn{height:44px;padding-top:0;padding-bottom:0}
.plg-bar{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin:12px 0 10px}
.plg-bar input[type=search]{flex:0 1 320px;min-width:200px;margin:0}
.plg-bar .btn{margin:0}
.pf label{font-size:.8rem;font-weight:700;color:#5b7a93;display:flex;flex-direction:column;gap:5px}
.pf input{width:100%}
.plg th,.plg td{padding:12px 10px;vertical-align:middle}
.plg th:first-child,.plg td:first-child{width:48px;color:#8aa3b6}
.plg td:nth-child(2){font-weight:700;color:#0f3552}
.plg th:nth-child(5),.plg td:nth-child(5){text-align:center}
.plg th:nth-child(6),.plg td:nth-child(6){text-align:right;white-space:nowrap;font-weight:700}
.plg tbody tr:nth-child(even) td{background:#fafdff}.plg tbody tr:hover td{background:#eef7fd}
.plg .e{display:none}.plg tr.edit .e{display:block}.plg tr.edit .v{display:none}
.plg tr.edit td{background:#fff9e6!important}
.plg .e input{width:100%;min-width:120px}
.plg .btn-sm{padding:7px 14px!important;font-size:.84rem!important;line-height:1.2;border-radius:10px!important;white-space:nowrap}
.plg .aksi{display:flex;gap:6px;flex-wrap:wrap}
.plg .a-edit{display:none}.plg tr.edit .a-edit{display:contents}.plg tr.edit .a-view{display:none}
.plg .kosong{color:#a0a8b0}
@media(max-width:860px){.pf{grid-template-columns:1fr}}

/* ===== Perbagus tampilan ===== */
.ch{display:flex;justify-content:space-between;align-items:baseline;gap:4px 14px;flex-wrap:wrap}
.ch h3{margin:0}
.ch .mute{font-size:.86rem}
.pf{margin-top:16px}
.pf input{height:44px}
.plg{border-collapse:separate;border-spacing:0}
.plg thead th{background:#f3f9fd;color:#6f8aa0;font-size:.7rem;letter-spacing:.06em;padding:10px;white-space:nowrap}
.plg thead th:first-child{border-radius:12px 0 0 12px}
.plg thead th:last-child{border-radius:0 12px 12px 0}
.plg td{border-bottom:1px solid #eef4f9}
.plg tbody tr:last-child td{border-bottom:0}
.plg .nmx{display:flex;align-items:center;gap:10px}
.plg .av{flex:none;width:32px;height:32px;border-radius:50%;background:#e6f3fc;color:#1d7fd1;display:grid;place-items:center;font-style:normal;font-weight:800;font-size:.85rem}
.plg .pill{display:inline-block;min-width:30px;padding:2px 10px;border-radius:999px;background:#eef3f8;color:#3d5a72;font-weight:700;font-size:.84rem}
</style>
<h1 style="margin:20px 0 16px">Data Pelanggan</h1>

<div class="card"><div class="ch"><h3>Tambah pelanggan baru</h3><span class="mute">Nama dan nomor HP wajib diisi</span></div>
  <form method="post" action="{{ route('pelanggan.store') }}" class="pf">@csrf<input type="hidden" name="_form" value="baru">
    <label>Nama lengkap<input name="nama" value="{{ old('_form') === 'baru' ? old('nama') : '' }}" placeholder="Contoh: Siti Rahma" minlength="2" maxlength="60" required></label>
    <label>Nomor HP<input name="telepon" value="{{ old('_form') === 'baru' ? old('telepon') : '' }}" placeholder="Contoh: 0812…" inputmode="tel" maxlength="16" required></label>
    <label>Alamat<input name="alamat" value="{{ old('_form') === 'baru' ? old('alamat') : '' }}" placeholder="Contoh: Pancoran Barat" maxlength="150"></label>
    <button class="btn">+ Tambahkan</button>
  </form>
</div>

<div class="card"><div class="ch"><h3>Daftar pelanggan</h3>@if($pelanggans->total() > 0)<span class="mute">Menampilkan {{ $pelanggans->firstItem() }}–{{ $pelanggans->lastItem() }} dari {{ $pelanggans->total() }} pelanggan @if($q !== '')untuk "{{ $q }}"@endif</span>@endif</div>
  <form method="get" action="{{ route('pelanggan') }}" class="plg-bar">
    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau nomor HP" style="max-width:300px" aria-label="Cari pelanggan">
    <button class="btn">Cari</button>
    @if($q !== '')<a class="btn out" href="{{ route('pelanggan') }}">Reset</a>@endif
  </form>
  <div class="tw"><table class="plg">
    <thead><tr><th>No</th><th>Nama</th><th>Nomor HP</th><th>Alamat</th><th>Order</th><th>Total bayar</th><th>Aksi</th></tr></thead>
    <tbody>@forelse($pelanggans as $i => $p)
      <tr id="row{{ $p->id }}"><td>{{ $pelanggans->firstItem() + $i }}</td>
        <td><form id="pl{{ $p->id }}" method="post" action="{{ route('pelanggan.update', $p) }}">@csrf</form>
          <span class="v nmx"><i class="av" aria-hidden="true">{{ mb_strtoupper(mb_substr($p->nama, 0, 1)) }}</i>{{ $p->nama }}</span>
          <input class="e" form="pl{{ $p->id }}" name="nama" value="{{ $p->nama }}" minlength="2" maxlength="60" aria-label="Nama" required></td>
        <td><span class="v">@if($p->telepon){{ $p->telepon }}@else<span class="tag">Belum ada HP</span>@endif</span>
          <input class="e" form="pl{{ $p->id }}" name="telepon" value="{{ $p->telepon }}" placeholder="Isi nomor HP" inputmode="tel" maxlength="16" aria-label="No. HP" required></td>
        <td><span class="v">@if($p->alamat){{ $p->alamat }}@else<span class="kosong">-</span>@endif</span>
          <input class="e" form="pl{{ $p->id }}" name="alamat" value="{{ $p->alamat }}" placeholder="Alamat" maxlength="150" aria-label="Alamat"></td>
        <td><span class="pill">{{ $p->orders_count }}</span></td>
        <td>Rp {{ number_format($p->belanja ?? 0, 0, ',', '.') }}</td>
        <td><div class="aksi">
          <span class="a-view" style="display:contents">
            <button type="button" class="btn out btn-sm" data-ubah="{{ $p->id }}">Ubah</button>
            @if($p->orders_count == 0)
              <form method="post" action="{{ route('pelanggan.hapus', $p) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus data pelanggan ' . $p->nama . '? Tindakan ini tidak bisa dibatalkan.') }})">@csrf
                <button class="btn out btn-sm" style="color:#c0392b;border-color:#e8b4ae">Hapus</button></form>
            @endif
          </span>
          <span class="a-edit">
            <button class="btn btn-sm" form="pl{{ $p->id }}">Simpan</button>
            <button type="button" class="btn out btn-sm" data-batal="{{ $p->id }}">Batal</button>
          </span>
        </div></td></tr>
    @empty
      <tr><td colspan="7" class="mute" style="text-align:center;padding:22px">@if($q !== '')Tidak ada pelanggan yang cocok dengan "{{ $q }}".@else Belum ada pelanggan. Tambahkan lewat form di atas.@endif</td></tr>
    @endforelse</tbody></table></div>
  <p class="mute" style="margin:12px 0 0;font-size:.85rem">Pelanggan yang sudah punya order tidak bisa dihapus, jadi tombol Hapus tidak muncul untuk mereka.</p>
  {{ $pelanggans->links('partials.paginasi') }}
</div>

<script>
document.addEventListener('click', function (ev) {
  var b = ev.target.closest('[data-ubah],[data-batal]');
  if (!b) return;
  var id = b.dataset.ubah || b.dataset.batal, row = document.getElementById('row' + id);
  if (!row) return;
  if (b.dataset.ubah) {
    row.classList.add('edit');
    var f = row.querySelector('input.e'); if (f) f.focus();
  } else {
    document.getElementById('pl' + id).reset();
    row.classList.remove('edit');
  }
});
</script>
@endsection
