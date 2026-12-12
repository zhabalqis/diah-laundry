@extends('layouts.app')
@section('judul', 'Kriteria')
@section('isi')
@include('spk._style')
@php
  $kr = [
    ['C1', 'Frekuensi Transaksi (Kedatangan)', 'Stabilitas retensi pelanggan', '#1e7fd6'],
    ['C2', 'Kuantitas Muatan Laundry (kg/pcs)', 'Kapasitas produksi harian', '#27b5c4'],
    ['C3', 'Total Pembayaran (Rp)', 'Kontribusi pendapatan (cash flow)', '#f5b82e'],
  ];
@endphp
<div class="sx">
  <div class="head">
    <div>
      <div class="crumb">Beranda › Metode SAW › Kriteria</div>
      <h1>Kriteria dan Bobot</h1>
      <p class="sub">Tiga kriteria penilaian pelanggan terbaik, bobotnya, dan aturan nilai 1 sampai 5.</p>
    </div>
    <div class="acts"><a class="btn2 pri" href="{{ route('spk.penilaian') }}">Lanjut ke Penilaian →</a></div>
  </div>

  <div class="kpis">
    <div class="kpi"><span class="ico">3</span><div><small>Jumlah kriteria</small><b>3 kriteria</b></div></div>
    <div class="kpi"><span class="ico t">Σ</span><div><small>Total bobot</small><b>{{ number_format(array_sum($bobot), 2, ',', '.') }}</b></div></div>
    <div class="kpi"><span class="ico g">↗</span><div><small>Jenis kriteria</small><b>3 benefit</b><em>makin besar makin baik</em></div></div>
    <div class="kpi"><span class="ico v">1-5</span><div><small>Skala nilai</small><b>5 = terbaik</b></div></div>
  </div>

  <div class="cols">
    <div class="card2">
      <div class="hd"><div><h2>Daftar kriteria</h2><p class="d">Bobot ditetapkan dari wawancara dengan pemilik Diah Laundry.</p></div></div>
      <div class="tw"><table>
        <thead><tr><th>Kode</th><th>Kriteria</th><th>Dasar penetapan</th><th>Bobot</th><th>Jenis</th></tr></thead><tbody>
        @foreach ($kr as $j => $k)
          <tr><td><span class="chip kode">{{ $k[0] }}</span></td><td><b>{{ $k[1] }}</b></td><td>{{ $k[2] }}</td>
            <td><b>{{ number_format($bobot[$j], 2, ',', '.') }}</b> <small class="d">{{ round($bobot[$j] * 100) }}%</small></td>
            <td><span class="chip ok">Benefit</span></td></tr>
        @endforeach
        </tbody></table></div>
    </div>
    <div class="card2">
      <div class="hd"><div><h2>Komposisi bobot</h2><p class="d">Total harus 1,00</p></div><span class="chip ok">Valid</span></div>
      <div class="bw">@foreach ($kr as $j => $k)<span style="width:{{ round($bobot[$j] * 100) }}%;background:{{ $k[3] }}"></span>@endforeach</div>
      <div class="leg">@foreach ($kr as $j => $k)<div><i style="background:{{ $k[3] }}"></i>{{ $k[0] }} {{ $k[1] }}<em>{{ round($bobot[$j] * 100) }}%</em></div>@endforeach</div>
    </div>
  </div>

  <div class="card2">
    <div class="hd"><div><h2>Aturan nilai (sub kriteria)</h2><p class="d">Nilai asli transaksi diubah dulu menjadi skor 1 sampai 5, baru dihitung dengan SAW.</p></div></div>
    <div class="tw"><table>
      <thead><tr><th>Skor</th><th>C1 Frekuensi Transaksi</th><th>C2 Kuantitas Muatan (kg atau pcs)</th><th>C3 Total Pembayaran</th></tr></thead><tbody>
      <tr><td><span class="sk s5" style="margin:0">5</span></td><td>6 kali atau lebih</td><td>lebih dari 50</td><td>lebih dari Rp 250.000</td></tr>
      <tr><td><span class="sk" style="margin:0">4</span></td><td>5 kali</td><td>41 sampai 50</td><td>Rp 200.001 sampai Rp 250.000</td></tr>
      <tr><td><span class="sk" style="margin:0">3</span></td><td>3 sampai 4 kali</td><td>26 sampai 40</td><td>Rp 120.001 sampai Rp 200.000</td></tr>
      <tr><td><span class="sk" style="margin:0">2</span></td><td>2 kali</td><td>10 sampai 25</td><td>Rp 50.001 sampai Rp 120.000</td></tr>
      <tr><td><span class="sk s1" style="margin:0">1</span></td><td>1 kali</td><td>kurang dari 10</td><td>Rp 50.000 atau kurang</td></tr>
      </tbody></table></div>
    <p class="catatan">Kalau pelanggan punya cucian kiloan dan satuan, C2 memakai yang lebih besar di antara total kg dan total pcs.</p>
  </div>

  <div class="card2">
    <h2>Rumus SAW</h2>
    <div class="rumus" style="margin-top:12px">
      Normalisasi: r<sub>ij</sub> = x<sub>ij</sub> / Max<sub>j</sub><br>
      Nilai preferensi: V<sub>i</sub> = Σ w<sub>j</sub> · r<sub>ij</sub><br>
      Max<sub>j</sub> = 5, dan pelanggan dengan V<sub>i</sub> tertinggi menjadi pelanggan terbaik.
    </div>
  </div>
</div>
@endsection
