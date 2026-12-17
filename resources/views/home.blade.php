@php
  $foto = function ($slot) {
      $f = glob(public_path("uploads/$slot.*"));
      return $f ? '/uploads/'.basename($f[0]).'?v='.filemtime($f[0]) : null;
  };
  $wa = 'https://wa.me/'.config('adsa.wa');
@endphp
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Adsa Trans Wisata | Perjalanan privat dan rombongan</title>
<meta name="description" content="Paket wisata dan sewa kendaraan dengan driver.">
<link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Figtree:wght@300;400;600&display=swap" rel="stylesheet">
<style>
:root{--night:#fff;--deep:#8f0e1b;--brass:#c8102e;--pearl:#fff;--ink:#241a1b}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;background:#fff;color:var(--ink);font:300 17px/1.75 Figtree,sans-serif}
.wrap{width:min(1180px,100% - 48px);margin:auto}
h1,h2,h3{font-family:Marcellus,serif;font-weight:400;line-height:1.12;margin:0 0 24px}
h1{font-size:clamp(2.8rem,6.5vw,5.6rem)}h2{font-size:clamp(2.1rem,4.5vw,3.6rem)}h3{font-size:clamp(1.7rem,3vw,2.6rem)}
a{color:inherit}
nav{display:flex;justify-content:space-between;align-items:center;gap:20px;padding:26px 0}
.brand{display:flex;gap:12px;align-items:center;font:1.35rem Marcellus,serif}.brand img{height:46px}
.menu a{text-decoration:none;margin-left:36px;background:linear-gradient(var(--brass),var(--brass)) 0 100%/0 1px no-repeat;transition:background-size .35s}
.menu a:hover{background-size:100% 1px}
.btn{display:inline-block;border:1px solid var(--brass);background:var(--brass);color:#fff;padding:15px 32px;font:600 1rem Figtree,sans-serif;text-decoration:none;cursor:pointer;transition:background .3s,color .3s}
.btn:hover{background:transparent;color:var(--brass)}
.gate{width:100%;object-fit:cover;display:block;background:var(--deep);aspect-ratio:4/5;
  clip-path:polygon(0 24%,10% 24%,10% 16%,22% 16%,22% 8%,36% 8%,36% 0,64% 0,64% 8%,78% 8%,78% 16%,90% 16%,90% 24%,100% 24%,100% 100%,0 100%)}
.hero{display:grid;grid-template-columns:1.15fr .85fr;gap:64px;align-items:center;min-height:calc(100vh - 100px);padding-bottom:40px}
.hero p{max-width:440px;margin:0 0 36px}
.hero .gate{max-height:78vh;animation:open 1.4s cubic-bezier(.2,.7,.2,1)}
@keyframes open{from{opacity:0;transform:translateY(48px)}}
section{padding:120px 0}.light{background:var(--pearl);color:var(--ink)}
.two{display:grid;grid-template-columns:1fr 1fr;gap:88px;align-items:center}
.pkg{display:grid;grid-template-columns:1.25fr 1fr;gap:72px;align-items:center;margin-top:88px}
.pkg:nth-of-type(even) .shot{order:2}
.shot{overflow:hidden}.shot .ph{width:100%;aspect-ratio:3/2;object-fit:cover;display:block;background:#f6dfe2;transition:transform 1s}
.shot:hover .ph{transform:scale(1.03)}
.price{font:1.6rem Marcellus,serif;margin:0 0 28px}
.route{list-style:none;padding:0;margin:56px 0 0;display:grid;grid-template-columns:repeat(4,1fr);border-top:1px solid var(--brass)}
.route li{position:relative;padding:32px 24px 0 0}
.route li::before{content:"";position:absolute;top:-6px;left:0;width:11px;height:11px;background:var(--brass);transform:rotate(45deg)}
.route b{display:block;font:1.4rem Marcellus,serif}
form{display:grid;grid-template-columns:1fr 1fr;gap:28px}.full{grid-column:1/-1}
input,select,textarea{display:block;width:100%;background:transparent;color:inherit;border:0;border-bottom:1px solid currentColor;padding:8px 0;font:inherit;}
option{color:#111}input:focus,select:focus,textarea:focus{outline:0;border-color:var(--brass)}
:focus-visible{outline:2px solid var(--brass);outline-offset:3px}
footer{background:var(--brass);color:#fff;padding:64px 0;text-align:center}
@media(max-width:800px){.hero,.two,.pkg,form{grid-template-columns:1fr;gap:40px}form{gap:20px}.pkg:nth-of-type(even) .shot{order:0}.menu{display:none}section{padding:72px 0}.route{grid-template-columns:1fr;border-top:0;border-left:1px solid var(--brass)}.route li{padding:0 0 28px 28px}.route li::before{top:8px;left:-6px}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
h1,h2,.brand,.price{color:var(--brass)}.gate,.shot .ph{background-color:#f6dfe2}
#alur,#booking{background:var(--brass)!important;color:#fff}#booking{border-top:1px solid #ffffff55}
#alur h2,#booking h2{color:#fff}#alur .route,#alur .route li{border-color:#fff}#alur .route li::before{background:#fff}
#booking .btn{background:#fff;border-color:#fff;color:var(--brass)}#booking .btn:hover{background:transparent;color:#fff}
#booking input:focus,#booking select:focus,#booking textarea:focus{border-color:#fff;border-bottom-width:2px}
#booking :focus-visible{outline-color:#fff}
</style>
</head>
<body>
<nav class="wrap">
  <span class="brand">@if($foto('logo'))<img src="{{ $foto('logo') }}" alt="">@endif Adsa Trans Wisata</span>
  <span class="menu"><a href="#tentang">Tentang</a><a href="#paket">Perjalanan</a><a href="#armada">Sewa mobil</a><a href="#alur">Alur</a><a href="#booking">Reservasi</a></span>
</nav>
<header class="wrap hero">
  <div><h1>Nikmati jalannya, bukan hanya tujuannya</h1>
    <p>Perjalanan wisata privat dan rombongan, lengkap dengan kendaraan dan driver.</p>
    <a class="btn" href="#paket">Lihat perjalanan</a></div>
  @if($foto('hero'))<img class="gate" src="{{ $foto('hero') }}" alt="Perjalanan bersama Adsa">@else<div class="gate"></div>@endif
</header>

<section id="tentang" class="light"><div class="wrap two">
  <div><h2>Anda duduk tenang, kami yang mengatur</h2>
    <p>Adsa Trans Wisata menyiapkan kendaraan, driver, dan susunan acara. Keluarga, sekolah, maupun kantor cukup menentukan tujuan dan tanggal.</p></div>
  @if($foto('tentang'))<img class="gate" src="{{ $foto('tentang') }}" alt="Armada Adsa">@else<div class="gate" style="background:#f6dfe2"></div>@endif
</div></section>

<section id="paket" class="light" style="padding-top:0"><div class="wrap"><h2>Pilihan perjalanan</h2>
  @foreach($packages->where('unit','orang') as $p)
  <article class="pkg">
    <div class="shot">@if($p->photo)<img class="ph" src="/uploads/{{ $p->photo }}" alt="{{ $p->name }}">@else<div class="ph"></div>@endif</div>
    <div><h3>{{ $p->name }}</h3><p class="price">Rp{{ number_format($p->price,0,',','.') }} per {{ $p->unit }}</p>
    <a class="btn" href="#booking" onclick="document.getElementById('pilih').value='{{ $p->id }}'">Pesan perjalanan</a></div>
  </article>
  @endforeach
</div></section>

<section id="armada" class="light" style="padding-top:0"><div class="wrap"><h2>Sewa mobil dengan driver</h2>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:32px">
  @foreach($packages->where('unit','hari') as $p)
  <article>
    <div class="shot">@if($p->photo)<img class="ph" src="/uploads/{{ $p->photo }}" alt="{{ $p->name }}">@else<div class="ph"></div>@endif</div>
    <h3 style="margin:24px 0 8px;font-size:1.7rem">{{ $p->name }}</h3>
    <p>@if($p->units){{ $p->units }} unit tersedia di armada<br>@endif
    {{ $p->price ? 'Rp'.number_format($p->price,0,',','.').' per hari' : 'Harga sesuai rute, tanyakan admin' }}</p>
    <a class="btn" href="#booking" onclick="document.getElementById('pilih').value='{{ $p->id }}'">Sewa mobil ini</a>
  </article>
  @endforeach
  </div>
</div></section>

<section id="alur"><div class="wrap"><h2>Dari rencana sampai pulang</h2>
  <ol class="route">
    <li><b>Pilih</b>Tentukan paket dan tanggal.</li>
    <li><b>Konfirmasi</b>Admin memastikan jadwal lewat WhatsApp.</li>
    <li><b>Berangkat</b>Kami jemput di titik yang disepakati.</li>
    <li><b>Pulang</b>Kami antar kembali setelah acara selesai.</li>
  </ol>
</div></section>

<section id="booking" style="background:var(--deep)"><div class="wrap two" style="align-items:start">
  <div><h2>Reservasi</h2><p>Kirim rencana Anda, lalu kita lanjutkan di WhatsApp.</p><a href="{{ $wa }}">Tanya admin dulu</a></div>
  <form method="post" action="/booking">@csrf
    @if($errors->any())<p class="full" role="alert">{{ $errors->first() }}</p>@endif
    <label>Nama<input name="name" value="{{ old('name') }}" required></label>
    <label>Nomor WhatsApp<input type="tel" name="phone" value="{{ old('phone') }}" required></label>
    <label class="full">Paket<select name="package" id="pilih">@foreach($packages as $p)<option value="{{ $p->id }}" @selected(old('package')==$p->id)>{{ $p->name }}</option>@endforeach</select></label>
    <label>Tanggal berangkat<input type="date" name="travel_date" value="{{ old('travel_date') }}" required></label>
    <label>Jumlah orang atau hari<input type="number" name="qty" min="1" value="{{ old('qty',1) }}" required></label>
    <label class="full">Catatan<textarea name="notes" rows="2">{{ old('notes') }}</textarea></label>
    <div class="full"><button class="btn">Kirim lewat WhatsApp</button></div>
  </form>
</div></section>
<footer><h3>Adsa Trans Wisata</h3><a href="{{ $wa }}">Hubungi kami di WhatsApp</a>
@if(is_file(public_path('uploads/kredit.json')))
<p style="font-size:.75rem;margin:32px 24px 0">Kredit foto:
@foreach(json_decode(file_get_contents(public_path('uploads/kredit.json')), true) ?: [] as $k)
  <a href="{{ $k['url'] }}">{{ $k['oleh'] }} ({{ $k['lisensi'] }})</a>@if(!$loop->last), @endif
@endforeach
</p>
@endif
</footer>
@if($errors->any())<script>location.hash='booking'</script>@endif
</body>
</html>
