<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk | Diah Laundry</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/favicon.svg') }}">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0}
:root{--navy:#0b3a5b;--blue:#1d7fd1;--teal:#2ec4c6;--muted:#5d7a90;--line:#dbe9f3}
body{font:16px/1.6 "Plus Jakarta Sans",system-ui,sans-serif;color:var(--navy);min-height:100vh;display:grid;grid-template-columns:1.1fr 1fr;background:#f3f9fc}

/* ===== Panel kiri: merek ===== */
.l{position:relative;overflow:hidden;color:#fff;padding:56px 56px 44px;display:flex;flex-direction:column;justify-content:center;gap:34px;background:linear-gradient(155deg,#0a3556 0%,#1470c4 58%,#2ec4c6 118%)}
.l>*{position:relative;z-index:1}
.bub{position:absolute!important;z-index:0!important;border-radius:50%;background:radial-gradient(circle at 30% 28%,#ffffff33,#ffffff08 65%);border:1px solid #ffffff26}
.bub.a{width:320px;height:320px;right:-110px;top:-100px}
.bub.b{width:200px;height:200px;left:-70px;bottom:-60px}
.hero .sapa{font-size:.92rem;font-weight:600;color:#ffffffbf;letter-spacing:.02em}
.hero h1{margin-top:6px;font-size:clamp(2.6rem,5vw,4rem);font-weight:800;line-height:1.05;letter-spacing:-.035em}
.hero p{margin-top:14px;max-width:430px;color:#ffffffd0}
.art{align-self:flex-start;width:100%;max-width:440px;background:#ffffff1c;border:1px solid #ffffff30;border-radius:28px;padding:26px;display:grid;place-items:center;backdrop-filter:blur(6px);animation:ayun 6s ease-in-out infinite alternate}
.art svg{width:100%;max-width:300px;height:auto}
@keyframes ayun{from{transform:translateY(0)}to{transform:translateY(-8px)}}
@media(prefers-reduced-motion:reduce){.art{animation:none}}

/* ===== Panel kanan: form ===== */
.r{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:22px;padding:32px;position:relative}
.box{width:100%;max-width:420px;background:#fff;border:1px solid #e3eef8;border-radius:24px;padding:36px 34px 32px;box-shadow:0 24px 50px -28px #0b3a5b40}
.box .logo{display:block;height:44px;width:auto;margin-bottom:22px}
.box h2{font-size:1.75rem;font-weight:800;letter-spacing:-.02em;line-height:1.2}
.sub{color:var(--muted);margin:6px 0 24px;font-size:.96rem}
label{display:block;font-weight:700;font-size:.86rem;margin-bottom:6px}
.f{position:relative;margin-bottom:16px}
.f .ik{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#8aa6bb;display:grid;pointer-events:none}
.f input{width:100%;font:inherit;font-size:.96rem;color:var(--navy);padding:13px 46px 13px 44px;border:1.5px solid var(--line);border-radius:13px;background:#f8fbfd;transition:border-color .15s,box-shadow .15s,background .15s}
.f input::placeholder{color:#a3b8c8}
.f input:focus{outline:0;border-color:var(--blue);background:#fff;box-shadow:0 0 0 4px #1d7fd122}
.f:focus-within .ik{color:var(--blue)}
.f .mata{position:absolute;right:8px;top:50%;transform:translateY(-50%);width:36px;height:36px;border:0;border-radius:10px;background:none;color:#8aa6bb;cursor:pointer;display:grid;place-items:center}
.f .mata:hover{background:#eef6fc;color:var(--blue)}
.f .mata .off{display:none}.f .mata.tampil .on{display:none}.f .mata.tampil .off{display:block}
.go{width:100%;display:flex;align-items:center;justify-content:center;gap:10px;margin-top:8px;border:0;border-radius:13px;padding:14px;font:700 1rem "Plus Jakarta Sans",system-ui,sans-serif;color:#fff;background:linear-gradient(120deg,#1d7fd1,#2ec4c6);cursor:pointer;box-shadow:0 14px 24px -14px #1d7fd1;transition:transform .15s,box-shadow .15s}
.go:hover{transform:translateY(-1px);box-shadow:0 18px 28px -14px #1d7fd1}
.go:focus-visible{outline:3px solid #2ec4c6;outline-offset:2px}
.err{display:flex;gap:10px;align-items:center;background:#ffecea;color:#9b2c1c;border:1px solid #f6cfca;border-radius:12px;padding:11px 14px;margin-bottom:18px;font-size:.92rem}
.r .hak{font-size:.82rem;color:#8aa6bb}

@media(max-width:900px){
  body{grid-template-columns:1fr}
  .l{padding:30px 24px 32px;gap:0}
  .art,.hero p,.hero .sapa,.bub{display:none}
  .hero h1{font-size:2.2rem;margin-top:0}
  .r{padding:24px 18px 36px}
  .box{padding:28px 22px}
}
</style>
</head>
<body>
<script>try { localStorage.removeItem('sbBuka'); } catch (e) {}</script>

<section class="l">
  <span class="bub a"></span><span class="bub b"></span>
  <div class="hero">
    <div class="sapa">Selamat datang di</div>
    <h1>Diah Laundry</h1>
    <p>Catat order, atur harga paket, lihat laporan, dan temukan pelanggan terbaik dengan metode SAW.</p>
  </div>
  <div class="art">@include('partials.hero')</div>
</section>

<main class="r">
  <div class="box">
    <img class="logo" src="{{ asset('images/logo/logo-navbar.svg') }}" alt="Diah Laundry">
    <h2>Selamat datang kembali</h2>
    <p class="sub">Masuk untuk mengelola Diah Laundry.</p>

    @if($errors->any())<div class="err" role="alert"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg><span>{{ $errors->first() }}</span></div>@endif

    <form method="post" action="{{ url('/login') }}">@csrf
      <label for="u">Username</label>
      <div class="f">
        <span class="ik"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
        <input id="u" name="username" value="{{ old('username') }}" placeholder="Masukkan username" autocomplete="username" autofocus required>
      </div>

      <label for="p">Password</label>
      <div class="f">
        <span class="ik"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></span>
        <input id="p" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
        <button type="button" class="mata" id="t" aria-label="Tampilkan password" aria-pressed="false">
          <span class="on"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></span>
          <span class="off"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.9 17.9A10.4 10.4 0 0 1 12 19c-6.4 0-10-7-10-7a18 18 0 0 1 4.1-4.9M9.9 5.2A9.6 9.6 0 0 1 12 5c6.4 0 10 7 10 7a18 18 0 0 1-2.2 3.2"/><path d="M1 1l22 22"/></svg></span>
        </button>
      </div>

      <button class="go">Masuk <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></button>
    </form>
  </div>
  <div class="hak">Diah Laundry</div>
</main>

<script>
(function () {
  var t = document.getElementById('t'), p = document.getElementById('p');
  t.addEventListener('click', function () {
    var lihat = p.type === 'password';
    p.type = lihat ? 'text' : 'password';
    t.classList.toggle('tampil', lihat);
    t.setAttribute('aria-pressed', lihat ? 'true' : 'false');
    t.setAttribute('aria-label', lihat ? 'Sembunyikan password' : 'Tampilkan password');
  });
})();
</script>
</body>
</html>
