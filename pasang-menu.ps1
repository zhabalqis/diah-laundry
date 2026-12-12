# Pasang menu SPK SAW: edit routes/web.php dan layout, lalu bersihkan cache.
# Jalankan dari folder project (yang ada file artisan). Aman dijalankan ulang.
$ErrorActionPreference = 'Stop'
if (-not (Test-Path 'artisan')) { Write-Host 'Jalankan dari folder project Laravel (yang ada file artisan).' -ForegroundColor Red; exit 1 }
$enc = New-Object System.Text.UTF8Encoding($false)

# 1. routes/web.php
$rutes = @(
  @('kriteria','kriteria'), @('subkriteria','sub-kriteria'), @('alternatif','alternatif'),
  @('penilaian','penilaian'), @('perhitungan','perhitungan')
)
$f = 'routes\web.php'
$t = [IO.File]::ReadAllText((Resolve-Path $f), $enc)
$baru = @()
foreach ($r in $rutes) {
  if ($t -notmatch ("spk\." + $r[0] + "'")) {
    $baru += "Route::get('/spk/" + $r[1] + "', [\App\Http\Controllers\SpkController::class, '" + $r[0] + "'])->name('spk." + $r[0] + "');"
  }
}
if ($baru.Count -eq 0) {
  Write-Host 'routes: semua sudah terpasang, dilewati.'
} else {
  $pola = "(?m)^([^\r\n]*->name\(['""]spk['""]\)\s*;[^\r\n]*)\r?$"
  if ($t -match $pola) {
    Copy-Item $f "$f.bak" -Force
    $tambah = "`r`n" + ($baru -join "`r`n")
    $t2 = [regex]::Replace($t, $pola, { param($m) $m.Groups[1].Value + $tambah }, 'IgnoreCase', [TimeSpan]::FromSeconds(5))
    [IO.File]::WriteAllText((Resolve-Path $f), $t2, $enc)
    Write-Host ('routes: ' + $baru.Count + ' route ditambahkan.')
  } else {
    Write-Host 'routes: baris ->name(spk) tidak ketemu. Tambahkan manual di web.php:' -ForegroundColor Yellow
    $baru | ForEach-Object { Write-Host $_ }
  }
}

# 3. view lama
$lamaView = 'resources\views\spk.blade.php'
if (Test-Path $lamaView) { Move-Item $lamaView "$lamaView.bak" -Force; Write-Host 'view lama spk.blade.php dipindah jadi .bak' }

# 3b. view SPK lama yang sudah digabung
foreach ($n in @('alternatif', 'perhitungan', 'subkriteria', '_atas')) {
  $v = 'resources\views\spk\' + $n + '.blade.php'
  if (Test-Path $v) { Remove-Item $v -Force }
}

# 4. cache
php artisan view:clear
php artisan route:clear
Write-Host 'Selesai. Buka http://127.0.0.1:8000/spk/kriteria' -ForegroundColor Green
