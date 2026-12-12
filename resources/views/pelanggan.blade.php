@extends('layouts.app')
@section('judul', 'Data Pelanggan')
@section('isi')

<style>
/* =========================================================
   Halaman Data Pelanggan (versi berwarna)
   Palet: biru (utama), hijau (uang/simpan), oranye (loyal), merah (hapus)
   ========================================================= */

.sr-only { position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }

/* ---------- Header kartu dengan ikon berwarna ---------- */
.ch {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 6px 14px;
}
.ch-kiri { display: flex; align-items: center; gap: 12px; }
.ch h3 { margin: 0; }
.ch .mute { font-size: .86rem; }

.ikon-judul {
  flex: none;
  display: grid;
  place-items: center;
  width: 38px;
  height: 38px;
  border-radius: 12px;
}
.ikon-judul svg { width: 20px; height: 20px; }
.ikon-judul.biru  { background: #e3f2fd; color: #1d7fd1; }
.ikon-judul.hijau { background: #e1f6ec; color: #16995f; }

/* Garis aksen warna di atas kartu */
.kartu-aksen { position: relative; overflow: hidden; }
.kartu-aksen::before {
  content: "";
  position: absolute;
  inset: 0 0 auto 0;
  height: 4px;
}
.kartu-aksen.biru::before  { background: linear-gradient(90deg, #1d7fd1, #4fc3f7); }
.kartu-aksen.hijau::before { background: linear-gradient(90deg, #16995f, #4fd1a5); }

/* ---------- Form tambah pelanggan ---------- */
.pf {
  display: grid;
  grid-template-columns: 1fr 1fr 1.3fr auto;
  gap: 14px;
  align-items: end;
  margin-top: 16px;
}
.pf label {
  display: flex;
  flex-direction: column;
  gap: 5px;
  font-size: .8rem;
  font-weight: 700;
  color: #5b7a93;
}
.pf input { width: 100%; height: 44px; }
.pf input:focus { border-color: #1d7fd1; box-shadow: 0 0 0 3px #e3f2fd; outline: 0; }
.pf .btn {
  height: 44px;
  padding-top: 0;
  padding-bottom: 0;
  background: linear-gradient(135deg, #1d7fd1, #34a8f0);
  box-shadow: 0 6px 14px rgba(29, 127, 209, .25);
}

/* ---------- Pencarian ---------- */
.plg-bar {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 10px;
  margin: 14px 0 12px;
}
.plg-bar input[type=search] {
  flex: 0 1 320px;
  min-width: 200px;
  max-width: 300px;
  margin: 0;
}
.plg-bar input[type=search]:focus { border-color: #1d7fd1; box-shadow: 0 0 0 3px #e3f2fd; outline: 0; }
.plg-bar .btn { margin: 0; }

/* ---------- Tabel ---------- */
.plg { border-collapse: separate; border-spacing: 0; }

.plg thead th {
  padding: 11px 10px;
  background: linear-gradient(90deg, #e3f2fd, #e6f7f3);
  color: #3d6f93;
  font-size: .7rem;
  letter-spacing: .06em;
  white-space: nowrap;
}
.plg thead th:first-child { border-radius: 12px 0 0 12px; }
.plg thead th:last-child  { border-radius: 0 12px 12px 0; }

.plg th,
.plg td { padding: 13px 10px; vertical-align: middle; }
.plg td { border-bottom: 1px solid #eef4f9; }
.plg tbody tr:last-child td { border-bottom: 0; }

.plg th:first-child,
.plg td:first-child { width: 48px; color: #8aa3b6; }
.plg td:nth-child(2) { font-weight: 700; color: #0f3552; }
.plg th:nth-child(5),
.plg td:nth-child(5) { text-align: center; }
.plg th:nth-child(6),
.plg td:nth-child(6) { text-align: right; white-space: nowrap; font-weight: 400; }

.plg tbody tr:nth-child(even) td { background: #fafdff; }
.plg tbody tr:hover td { background: #eef7fd; }
.plg tbody tr:hover td:first-child { box-shadow: inset 4px 0 0 #1d7fd1; }

/* Nomor HP & alamat dengan ikon berwarna */
.plg .info { display: inline-flex; align-items: center; gap: 8px; }
.plg .info svg { flex: none; width: 16px; height: 16px; }
.plg .info.hp svg     { color: #16995f; }
.plg .info.alamat svg { color: #e0613a; }
.plg .kosong { color: #a0a8b0; }

/* Badge jumlah order, warna menurut banyaknya order */
.plg .pill {
  display: inline-block;
  min-width: 34px;
  padding: 3px 11px;
  border-radius: 999px;
  font-weight: 800;
  font-size: .84rem;
}
.plg .pill.o0 { background: #eef3f8; color: #6f8aa0; }
.plg .pill.o1 { background: #e3f2fd; color: #1d7fd1; }
.plg .pill.o2 { background: #e1f6ec; color: #16995f; }
.plg .pill.o3 { background: #fff0dc; color: #d9730d; }

/* Total bayar berwarna hijau */

.plg .baris-kosong { text-align: center; padding: 26px; }

/* ---------- Mode lihat / mode ubah ---------- */
.plg .e { display: none; }
.plg .e input { width: 100%; min-width: 120px; }

.plg tr.edit .e { display: block; }
.plg tr.edit .v { display: none; }
.plg tr.edit td { background: #fff9e6 !important; box-shadow: none !important; }

/* ---------- Tombol aksi ---------- */
.plg .btn-sm {
  padding: 7px 14px !important;
  font-size: .84rem !important;
  line-height: 1.2;
  border-radius: 10px !important;
  white-space: nowrap;
}
.plg .aksi { display: flex; flex-wrap: wrap; gap: 6px; }

.plg .a-view { display: contents; }
.plg .a-edit { display: none; }
.plg tr.edit .a-view { display: none; }
.plg tr.edit .a-edit { display: contents; }

.plg .btn-ubah { display: inline-flex; align-items: center; gap: 6px; }
.plg .btn-ubah svg { width: 14px; height: 14px; }
.plg .btn-ubah  { background: #e3f2fd !important; color: #1d7fd1 !important; border: 1px solid #b9defa !important; }
.plg .btn-hapus { background: #fdeceb !important; color: #c0392b !important; border: 1px solid #f3c1bc !important; }
.plg .btn-simpan { background: #16995f !important; color: #fff !important; border: 1px solid #16995f !important; }
.plg .btn-batal  { background: #eef3f8 !important; color: #5b7a93 !important; border: 1px solid #d5e2ec !important; }

.plg .btn-ubah:hover  { background: #d2eafc !important; }
.plg .btn-hapus:hover { background: #fbdad7 !important; }

/* ---------- Catatan bawah tabel ---------- */
.catatan {
  margin: 14px 0 0;
  padding: 10px 14px;
  border-radius: 12px;
  background: #fff8e8;
  color: #8a6d1f;
  font-size: .85rem;
}

@media (max-width: 860px) {
  .pf { grid-template-columns: 1fr; }
}
</style>

<h1 class="sr-only">Data Pelanggan</h1>


{{-- =========================================================
     Form tambah pelanggan baru
     ========================================================= --}}
<div class="card kartu-aksen biru">
  <div class="ch">
    <div class="ch-kiri">
      <span class="ikon-judul biru">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
      </span>
      <h3>Tambah pelanggan baru</h3>
    </div>
    <span class="mute">Nama dan nomor HP wajib diisi</span>
  </div>

  <form method="post" action="{{ route('pelanggan.store') }}" class="pf">
    @csrf
    <input type="hidden" name="_form" value="baru">

    <label>Nama lengkap
      <input name="nama"
             value="{{ old('_form') === 'baru' ? old('nama') : '' }}"
             placeholder="Contoh: Siti Rahma"
             minlength="2" maxlength="60" required>
    </label>

    <label>Nomor HP
      <input name="telepon"
             value="{{ old('_form') === 'baru' ? old('telepon') : '' }}"
             placeholder="Contoh: 0812…"
             inputmode="tel" maxlength="16" required>
    </label>

    <label>Alamat
      <input name="alamat"
             value="{{ old('_form') === 'baru' ? old('alamat') : '' }}"
             placeholder="Contoh: Pancoran Barat"
             maxlength="150">
    </label>

    <button class="btn">+ Tambahkan</button>
  </form>
</div>


{{-- =========================================================
     Daftar pelanggan
     ========================================================= --}}
<div class="card kartu-aksen hijau">
  <div class="ch">
    <div class="ch-kiri">
      <span class="ikon-judul hijau">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </span>
      <h3>Daftar pelanggan</h3>
    </div>
    @php
      // jumlah data sudah ada di nomor halaman, jadi hanya ditulis bila tidak ada nomor halaman atau sedang mencari
      $ket = [];
      if (!$pelanggans->hasPages()) { $ket[] = $pelanggans->total() . ' pelanggan'; }
      if ($q !== '') { $ket[] = 'hasil untuk "' . $q . '"'; }
    @endphp
    @if($pelanggans->total() > 0 && $ket)
      <span class="mute">{{ implode(' · ', $ket) }}</span>
    @endif
  </div>

  {{-- Pencarian --}}
  <form method="get" action="{{ route('pelanggan') }}" class="plg-bar">
    <input type="search" name="q" value="{{ $q }}"
           placeholder="Cari nama atau nomor HP" aria-label="Cari pelanggan">
    <button class="btn">Cari</button>
    @if($q !== '')
      <a class="btn out" href="{{ route('pelanggan') }}">Reset</a>
    @endif
  </form>

  {{-- Tabel --}}
  <div class="tw">
    <table class="plg">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Nomor HP</th>
          <th>Alamat</th>
          <th>Order</th>
          <th>Total bayar</th>
          <th>Aksi</th>
        </tr>
      </thead>

      <tbody>
        @forelse($pelanggans as $i => $p)
          @php
            $jml  = (int) $p->orders_count;
            $tier = $jml === 0 ? 'o0' : ($jml <= 2 ? 'o1' : ($jml <= 5 ? 'o2' : 'o3'));
            $bayar = (float) ($p->belanja ?? 0);
          @endphp
          <tr id="row{{ $p->id }}">
            <td>{{ $pelanggans->firstItem() + $i }}</td>

            {{-- Nama --}}
            <td>
              <form id="pl{{ $p->id }}" method="post" action="{{ route('pelanggan.update', $p) }}">@csrf</form>
              <span class="v">{{ $p->nama }}</span>
              <input class="e" form="pl{{ $p->id }}" name="nama" value="{{ $p->nama }}"
                     minlength="2" maxlength="60" aria-label="Nama" required>
            </td>

            {{-- Nomor HP --}}
            <td>
              <span class="v">
                @if($p->telepon)
                  <span class="info hp">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.34 1.78.64 2.62a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.46-1.21a2 2 0 0 1 2.11-.45c.84.3 1.72.52 2.62.64a2 2 0 0 1 1.72 2z"/></svg>
                    {{ $p->telepon }}
                  </span>
                @else
                  <span class="tag">Belum ada HP</span>
                @endif
              </span>
              <input class="e" form="pl{{ $p->id }}" name="telepon" value="{{ $p->telepon }}"
                     placeholder="Isi nomor HP" inputmode="tel" maxlength="16"
                     aria-label="No. HP" required>
            </td>

            {{-- Alamat --}}
            <td>
              <span class="v">
                @if($p->alamat)
                  <span class="info alamat">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    {{ $p->alamat }}
                  </span>
                @else
                  <span class="kosong">-</span>
                @endif
              </span>
              <input class="e" form="pl{{ $p->id }}" name="alamat" value="{{ $p->alamat }}"
                     placeholder="Alamat" maxlength="150" aria-label="Alamat">
            </td>

            {{-- Jumlah order & total bayar --}}
            <td><span class="pill {{ $tier }}">{{ $jml }}</span></td>
            <td>Rp {{ number_format($bayar, 0, ',', '.') }}</td>

            {{-- Aksi --}}
            <td>
              <div class="aksi">
                <span class="a-view">
                  <button type="button" class="btn btn-sm btn-ubah" data-ubah="{{ $p->id }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                    Ubah
                  </button>

                  @if($p->orders_count == 0)
                    <form method="post" action="{{ route('pelanggan.hapus', $p) }}"
                          onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus data pelanggan ' . $p->nama . '? Tindakan ini tidak bisa dibatalkan.') }})">
                      @csrf
                      <button class="btn btn-sm btn-hapus">Hapus</button>
                    </form>
                  @endif
                </span>

                <span class="a-edit">
                  <button class="btn btn-sm btn-simpan" form="pl{{ $p->id }}">Simpan</button>
                  <button type="button" class="btn btn-sm btn-batal" data-batal="{{ $p->id }}">Batal</button>
                </span>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="mute baris-kosong">
              @if($q !== '')
                Tidak ada pelanggan yang cocok dengan "{{ $q }}".
              @else
                Belum ada pelanggan. Tambahkan lewat form di atas.
              @endif
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <p class="catatan">
    Pelanggan yang sudah punya order tidak bisa dihapus, jadi tombol Hapus tidak muncul untuk mereka.
  </p>

  {{ $pelanggans->links('partials.paginasi') }}
</div>


<script>
// Beralih antara mode lihat dan mode ubah pada baris pelanggan
document.addEventListener('click', function (ev) {
  var btn = ev.target.closest('[data-ubah],[data-batal]');
  if (!btn) return;

  var id  = btn.dataset.ubah || btn.dataset.batal;
  var row = document.getElementById('row' + id);
  if (!row) return;

  if (btn.dataset.ubah) {
    row.classList.add('edit');
    var field = row.querySelector('input.e');
    if (field) field.focus();
  } else {
    document.getElementById('pl' + id).reset();
    row.classList.remove('edit');
  }
});
</script>

@endsection
