@extends('layouts.app')
@section('judul', 'Penilaian')
@section('isi')
@include('spk._style')
@php $rp = fn($x) => 'Rp ' . number_format($x, 0, ',', '.'); @endphp
<div class="sx">
  <div class="head">
    <div>
      <div class="crumb">Beranda › Metode SAW › Penilaian</div>
      <h1>Penilaian Pelanggan</h1>
      <p class="sub">Nilai asli tiap pelanggan diambil otomatis dari order lunas, lalu diubah menjadi skor 1 sampai 5.</p>
    </div>
    <div class="acts">
      <form method="GET"><select name="bulan" aria-label="Pilih bulan" onchange="this.form.submit()">@foreach ($daftarBulan as $nilai => $label)<option value="{{ $nilai }}" @selected($nilai === $bulanDipilih)>{{ $label }}</option>@endforeach</select></form>
      <a class="btn2 pri" href="{{ route('spk', ['bulan' => $bulanDipilih, 'hitung' => 1]) }}"><svg class="ic" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex:none"><rect x="4" y="2" width="16" height="20" rx="2.5"/><rect x="7.5" y="5.5" width="9" height="4" rx="1"/><path d="M8 13.5h.01M12 13.5h.01M16 13.5h.01M8 17.5h.01M12 17.5h.01M16 17.5h.01" stroke-width="2.6"/></svg> Hitung SAW</a>
    </div>
  </div>

  @if ($hasil->isEmpty())
    <div class="card2"><p class="kosong">Belum ada order lunas di {{ $bulanLabel }}. Tambahkan order di Dashboard dan selesaikan pembayarannya, penilaian akan muncul otomatis.</p></div>
  @else
    <div class="kpis">
      <div class="kpi"><span class="ico">◷</span><div><small>Periode</small><b>{{ $bulanLabel }}</b></div></div>
      <div class="kpi"><span class="ico t">{{ $hasil->count() }}</span><div><small>Pelanggan dinilai</small><b>{{ $hasil->count() }} pelanggan</b></div></div>
      <div class="kpi"><span class="ico g">{{ $hasil->sum('frekuensi') }}</span><div><small>Order lunas</small><b>{{ $hasil->sum('frekuensi') }} order</b></div></div>
      <div class="kpi"><span class="ico v">Rp</span><div><small>Total pembayaran</small><b>{{ $rp($hasil->sum('total')) }}</b></div></div>
    </div>

    <div class="card2">
      <div class="hd"><div><h2>Matriks penilaian</h2><p class="d">Angka di kotak adalah skor 1 sampai 5 (aturannya ada di menu Kriteria).</p></div></div>
      <div class="tw"><table>
        <thead><tr><th>#</th><th>Pelanggan</th><th>C1 Frekuensi Transaksi</th><th>C2 Kuantitas Muatan</th><th>C3 Total Pembayaran</th></tr></thead><tbody>
        @foreach ($hasil as $h)
          <tr><td>{{ $loop->iteration }}</td><td class="nm"><b>{{ $h['nama'] }}</b><small>{{ $h['kode'] }}</small></td>
            <td>{{ $h['frekuensi'] }} kali<span class="sk {{ $h['nilai'][0] == 5 ? 's5' : ($h['nilai'][0] == 1 ? 's1' : '') }}">{{ $h['nilai'][0] }}</span></td>
            <td>{{ $h['kuantitas'] }}<span class="sk {{ $h['nilai'][1] == 5 ? 's5' : ($h['nilai'][1] == 1 ? 's1' : '') }}">{{ $h['nilai'][1] }}</span></td>
            <td>{{ $rp($h['total']) }}<span class="sk {{ $h['nilai'][2] == 5 ? 's5' : ($h['nilai'][2] == 1 ? 's1' : '') }}">{{ $h['nilai'][2] }}</span></td></tr>
        @endforeach
        </tbody></table></div>
      <p class="catatan">Pelanggan masuk otomatis dari order berstatus Sukses pada bulan terpilih, jadi admin tidak perlu mengisi nilai manual.</p>
    </div>
  @endif
</div>
@endsection
