@php
  $foto = function ($slot) {
      $f = glob(public_path("uploads/$slot.*"));
      return $f ? '/uploads/'.basename($f[0]).'?v='.filemtime($f[0]) : null;
  };
  $waNumber = config('adsa.wa', '628xxxxxxxxxx');
  $wa = 'https://wa.me/'.$waNumber;

  // Sosial media — ganti URL-nya sesuai akun asli
  $social = [
    'instagram' => env('SOCIAL_IG', 'https://instagram.com/adsatrans'),
    'facebook'  => env('SOCIAL_FB', 'https://facebook.com/adsatrans'),
    'tiktok'    => env('SOCIAL_TT', 'https://tiktok.com/@adsatrans'),
  ];

  // Hanya URL yang sudah diverifikasi load (HTTP 200)
  $img = [
    'hero'     => $foto('hero')    ?: 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1800&q=85&auto=format&fit=crop',
    'tentang'  => $foto('tentang') ?: 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=1400&q=85&auto=format&fit=crop',
    'van'      => 'https://images.unsplash.com/photo-1570125909232-eb263c188f7e?w=900&q=85&auto=format&fit=crop',
    'car'      => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=900&q=85&auto=format&fit=crop',
    'road'     => 'https://images.unsplash.com/photo-1464219789935-c2d9d9aba644?w=900&q=85&auto=format&fit=crop',
    'temple'   => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=900&q=85&auto=format&fit=crop',
    'beach'    => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=900&q=85&auto=format&fit=crop',
    'family'   => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=900&q=85&auto=format&fit=crop',
    'hotel'    => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=900&q=85&auto=format&fit=crop',
    'nature'   => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=900&q=85&auto=format&fit=crop',
    'interior' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=900&q=85&auto=format&fit=crop',
  ];
@endphp
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Adsa Trans Wisata — Perjalanan Privat & Rombongan</title>
<meta name="description" content="Paket wisata privat dan sewa mobil dengan driver. Nyaman, aman, tepat waktu.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --red: #c41e3a;
    --red-deep: #8b1528;
    --black: #111111;
    --gray: #5c5c5c;
    --line: #e8e8e8;
    --off: #f7f6f4;
    --white: #ffffff;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }
  body {
    font-family: Inter, system-ui, -apple-system, sans-serif;
    font-size: 16px;
    line-height: 1.6;
    color: var(--black);
    background: var(--white);
    -webkit-font-smoothing: antialiased;
  }
  img { display: block; max-width: 100%; height: auto; }
  a { color: inherit; text-decoration: none; }
  button, input, select, textarea { font: inherit; }

  .container {
    width: min(1100px, calc(100% - 48px));
    margin-inline: auto;
  }

  h1, h2, h3 {
    font-family: "Libre Baskerville", Georgia, serif;
    font-weight: 400;
    line-height: 1.2;
  }
  h1 { font-size: clamp(2.4rem, 5vw, 3.75rem); }
  h2 { font-size: clamp(1.85rem, 3.5vw, 2.6rem); }
  h3 { font-size: 1.35rem; }

  .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 48px;
    padding: 0 28px;
    background: var(--red);
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.02em;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background .2s;
  }
  .btn:hover { background: var(--red-deep); }
  .btn-sm {
    height: 40px;
    padding: 0 18px;
    font-size: 13px;
  }
  .btn-ghost {
    background: transparent;
    color: #fff;
    border: 1.5px solid rgba(255,255,255,.5);
  }
  .btn-ghost:hover {
    background: rgba(255,255,255,.12);
    border-color: #fff;
  }
  .btn-line {
    background: transparent;
    color: var(--red);
    border: 1.5px solid var(--red);
  }
  .btn-line:hover {
    background: var(--red);
    color: #fff;
  }

  /* ===== TOP BAR ===== */
  .topbar {
    background: var(--black);
    color: rgba(255,255,255,.8);
    font-size: 13px;
    padding: 10px 0;
  }
  .topbar-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
  }
  .topbar-left {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
  }
  .topbar a {
    color: rgba(255,255,255,.85);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: color .2s;
  }
  .topbar a:hover { color: #fff; }
  .topbar-social {
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .topbar-social a {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.25);
    display: grid;
    place-items: center;
    transition: background .2s, border-color .2s;
  }
  .topbar-social a:hover {
    background: var(--red);
    border-color: var(--red);
    color: #fff;
  }
  .topbar-social svg { width: 14px; height: 14px; fill: currentColor; }

  /* ===== NAV ===== */
  header.site-header {
    position: absolute;
    top: 52px;
    left: 0; right: 0;
    z-index: 40;
    padding: 22px 0;
  }
  .nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
  }
  .logo {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #fff;
    font-family: "Libre Baskerville", serif;
    font-size: 1.2rem;
  }
  .logo img {
    height: 38px;
    width: auto;
    border-radius: 3px;
  }
  .nav-right {
    display: flex;
    align-items: center;
    gap: 28px;
  }
  .nav-links {
    display: flex;
    gap: 24px;
  }
  .nav-links a {
    color: rgba(255,255,255,.88);
    font-size: 13.5px;
    font-weight: 500;
    transition: color .2s;
  }
  .nav-links a:hover { color: #fff; }
  @media (max-width: 900px) {
    .nav-links { display: none; }
    header.site-header { top: auto; position: relative; background: var(--black); padding: 16px 0; }
    .logo { color: #fff; }
    .hero-inner { padding-top: 48px; }
  }

  /* ===== HERO ===== */
  .hero {
    position: relative;
    min-height: 92vh;
    display: flex;
    align-items: flex-end;
    background: #1a1a1a;
    color: #fff;
    overflow: hidden;
  }
  .hero-photo {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center 40%;
  }
  .hero-photo::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,.85) 0%, rgba(0,0,0,.4) 50%, rgba(0,0,0,.3) 100%);
  }
  .hero-inner {
    position: relative;
    z-index: 2;
    padding: 140px 0 72px;
    max-width: 640px;
  }
  .hero-tag {
    display: inline-block;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #f5a3b0;
    margin-bottom: 16px;
  }
  .hero h1 {
    margin-bottom: 18px;
    text-shadow: 0 2px 20px rgba(0,0,0,.3);
  }
  .hero p {
    font-size: 1.05rem;
    color: rgba(255,255,255,.85);
    max-width: 44ch;
    margin-bottom: 28px;
    line-height: 1.7;
  }
  .hero-ctas {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 36px;
  }
  .hero-stats {
    display: flex;
    gap: 32px;
    flex-wrap: wrap;
    padding-top: 28px;
    border-top: 1px solid rgba(255,255,255,.15);
  }
  .hero-stat strong {
    display: block;
    font-family: "Libre Baskerville", serif;
    font-size: 1.5rem;
    color: #fff;
  }
  .hero-stat span {
    font-size: 12.5px;
    color: rgba(255,255,255,.6);
  }

  /* ===== ABOUT ===== */
  .about { padding: 100px 0; }
  .about-grid {
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    gap: 64px;
    align-items: center;
  }
  .about-visual { position: relative; }
  .about-visual img {
    width: 100%;
    aspect-ratio: 4/5;
    object-fit: cover;
    border-radius: 2px;
  }
  .about-badge {
    position: absolute;
    bottom: 24px;
    left: 24px;
    right: 24px;
    background: var(--white);
    padding: 18px 20px;
    border-radius: 2px;
    box-shadow: 0 12px 40px rgba(0,0,0,.15);
  }
  .about-badge strong {
    display: block;
    font-size: 15px;
    margin-bottom: 2px;
  }
  .about-badge span {
    font-size: 13px;
    color: var(--gray);
  }
  .about-copy .label {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--red);
    margin-bottom: 12px;
  }
  .about-copy h2 { margin-bottom: 16px; }
  .about-copy > p {
    color: var(--gray);
    margin-bottom: 28px;
    max-width: 40ch;
  }
  .features { display: grid; gap: 18px; }
  .feature {
    display: grid;
    grid-template-columns: 28px 1fr;
    gap: 14px;
    align-items: start;
  }
  .feature-num {
    font-family: "Libre Baskerville", serif;
    font-size: 1.1rem;
    color: var(--red);
    line-height: 1.4;
  }
  .feature strong {
    display: block;
    font-size: 14.5px;
    margin-bottom: 2px;
  }
  .feature span {
    font-size: 13.5px;
    color: var(--gray);
    line-height: 1.5;
  }

  /* ===== PACKAGES ===== */
  .packages {
    padding: 100px 0;
    background: var(--off);
  }
  .section-intro {
    max-width: 480px;
    margin-bottom: 48px;
  }
  .section-intro .label {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--red);
    margin-bottom: 10px;
  }
  .section-intro h2 { margin-bottom: 12px; }
  .section-intro p { color: var(--gray); }

  .pkg-stack { display: grid; gap: 28px; }
  .pkg {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    background: var(--white);
    border-radius: 2px;
    overflow: hidden;
    box-shadow: 0 2px 16px rgba(0,0,0,.04);
  }
  .pkg:nth-child(even) { grid-template-columns: 1fr 1.15fr; }
  .pkg:nth-child(even) .pkg-media { order: 2; }
  .pkg-media {
    position: relative;
    min-height: 280px;
  }
  .pkg-media img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .pkg-body {
    padding: 40px 36px;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .pkg-body h3 { margin-bottom: 8px; }
  .pkg-price {
    font-family: "Libre Baskerville", serif;
    font-size: 1.5rem;
    color: var(--red);
    margin-bottom: 20px;
  }
  .pkg-price small {
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 500;
    color: var(--gray);
  }

  /* ===== FLEET ===== */
  .fleet { padding: 100px 0; }
  .fleet-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
  }
  .fleet-card {
    border: 1px solid var(--line);
    border-radius: 2px;
    overflow: hidden;
    transition: box-shadow .25s;
  }
  .fleet-card:hover { box-shadow: 0 12px 36px rgba(0,0,0,.08); }
  .fleet-card .media {
    aspect-ratio: 16/11;
    background: #eee;
    overflow: hidden;
  }
  .fleet-card .media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s ease;
  }
  .fleet-card:hover .media img { transform: scale(1.04); }
  .fleet-card .body { padding: 22px 22px 26px; }
  .fleet-card h3 { font-size: 1.2rem; margin-bottom: 6px; }
  .fleet-card p {
    font-size: 13.5px;
    color: var(--gray);
    margin-bottom: 16px;
  }

  /* ===== PROCESS ===== */
  .process {
    padding: 90px 0;
    background: var(--black);
    color: #fff;
  }
  .process .section-intro .label { color: #f5a3b0; }
  .process .section-intro p { color: rgba(255,255,255,.6); }
  .steps {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 32px;
    list-style: none;
    margin-top: 48px;
  }
  .step {
    border-top: 1px solid rgba(255,255,255,.18);
    padding-top: 24px;
  }
  .step-n {
    font-family: "Libre Baskerville", serif;
    font-size: 1.6rem;
    color: var(--red);
    margin-bottom: 14px;
  }
  .step h3 {
    font-size: 1.15rem;
    margin-bottom: 8px;
    color: #fff;
  }
  .step p {
    font-size: 14px;
    color: rgba(255,255,255,.55);
    line-height: 1.55;
  }

  /* ===== BOOKING ===== */
  .booking {
    padding: 100px 0;
    background: var(--off);
  }
  .booking-layout {
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    gap: 56px;
    align-items: start;
  }
  .booking-copy .label {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--red);
    margin-bottom: 10px;
  }
  .booking-copy h2 { margin-bottom: 14px; }
  .booking-copy p {
    color: var(--gray);
    margin-bottom: 24px;
    max-width: 36ch;
  }
  .booking-form {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 2px;
    padding: 32px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px 16px;
  }
  .full { grid-column: 1 / -1; }
  .field label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--gray);
    margin-bottom: 6px;
  }
  .field input,
  .field select,
  .field textarea {
    width: 100%;
    height: 44px;
    padding: 0 12px;
    border: 1px solid var(--line);
    border-radius: 3px;
    background: var(--white);
    color: var(--black);
    transition: border-color .2s, box-shadow .2s;
  }
  .field textarea {
    height: auto;
    padding: 10px 12px;
    resize: vertical;
  }
  .field input:focus,
  .field select:focus,
  .field textarea:focus {
    outline: none;
    border-color: var(--red);
    box-shadow: 0 0 0 3px rgba(196,30,58,.1);
  }
  .form-error {
    grid-column: 1 / -1;
    background: #fff1f2;
    color: var(--red-deep);
    font-size: 14px;
    padding: 12px 14px;
    border-radius: 3px;
  }

  /* ===== FOOTER ===== */
  footer {
    background: var(--black);
    color: rgba(255,255,255,.65);
    padding: 64px 0 40px;
  }
  .footer-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr 1fr;
    gap: 48px;
    margin-bottom: 48px;
    text-align: left;
  }
  footer h3 {
    color: #fff;
    margin-bottom: 12px;
    font-size: 1.35rem;
  }
  footer h4 {
    color: #fff;
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 16px;
  }
  .footer-brand p {
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 20px;
    max-width: 32ch;
  }
  .footer-social {
    display: flex;
    gap: 10px;
  }
  .footer-social a {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.2);
    display: grid;
    place-items: center;
    color: rgba(255,255,255,.8);
    transition: background .2s, border-color .2s, color .2s;
  }
  .footer-social a:hover {
    background: var(--red);
    border-color: var(--red);
    color: #fff;
  }
  .footer-social svg { width: 16px; height: 16px; fill: currentColor; }
  .footer-links {
    list-style: none;
    display: grid;
    gap: 10px;
  }
  .footer-links a {
    font-size: 14px;
    color: rgba(255,255,255,.65);
    transition: color .2s;
  }
  .footer-links a:hover { color: #fff; }
  .footer-contact {
    list-style: none;
    display: grid;
    gap: 12px;
    font-size: 14px;
  }
  .footer-contact a { color: rgba(255,255,255,.85); }
  .footer-contact a:hover { color: #fff; }
  .footer-bottom {
    border-top: 1px solid rgba(255,255,255,.1);
    padding-top: 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 12px;
    color: rgba(255,255,255,.4);
  }
  .credits a { color: rgba(255,255,255,.5); }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 900px) {
    .about-grid,
    .pkg,
    .pkg:nth-child(even),
    .booking-layout,
    .footer-grid {
      grid-template-columns: 1fr;
      gap: 32px;
    }
    .pkg:nth-child(even) .pkg-media { order: 0; }
    .pkg-media { min-height: 220px; }
    .pkg-body { padding: 28px 24px; }
    .fleet-grid { grid-template-columns: 1fr 1fr; }
    .steps { grid-template-columns: 1fr 1fr; gap: 28px; }
    .booking-form { grid-template-columns: 1fr; }
    .about, .packages, .fleet, .booking { padding: 72px 0; }
    .about-visual img { aspect-ratio: 16/11; }
    .hero { min-height: 80vh; }
  }
  @media (max-width: 560px) {
    .fleet-grid,
    .steps { grid-template-columns: 1fr; }
    .hero-inner { padding-bottom: 48px; }
    .container { width: calc(100% - 32px); }
    .topbar-left span:nth-child(2) { display: none; }
  }
  @media (prefers-reduced-motion: reduce) {
    * { animation: none !important; transition: none !important; }
  }
</style>
</head>
<body>

{{-- TOP BAR: kontak + sosial --}}
<div class="topbar">
  <div class="container topbar-inner">
    <div class="topbar-left">
      <a href="{{ $wa }}" target="_blank" rel="noopener">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        WhatsApp
      </a>
      <span style="opacity:.5">|</span>
      <span>Perjalanan privat & rombongan · Jawa & Bali</span>
    </div>
    <div class="topbar-social">
      <a href="{{ $social['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram">
        <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
      </a>
      <a href="{{ $social['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook">
        <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
      </a>
      <a href="{{ $social['tiktok'] }}" target="_blank" rel="noopener" aria-label="TikTok" title="TikTok">
        <svg viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
      </a>
    </div>
  </div>
</div>

<header class="site-header">
  <div class="container nav">
    <a href="/" class="logo">
      @if($foto('logo'))
        <img src="{{ $foto('logo') }}" alt="">
      @endif
      Adsa Trans Wisata
    </a>
    <div class="nav-right">
      <nav class="nav-links">
        <a href="#tentang">Tentang</a>
        <a href="#paket">Perjalanan</a>
        <a href="#armada">Armada</a>
        <a href="#alur">Alur</a>
        <a href="#booking">Reservasi</a>
      </nav>
      <a class="btn btn-sm" href="#booking">Reservasi</a>
    </div>
  </div>
</header>

<section class="hero">
  <div class="hero-photo" style="background-image:url('{{ $img['hero'] }}')"></div>
  <div class="container hero-inner">
    <span class="hero-tag">Privat · Rombongan · Driver</span>
    <h1>Nikmati jalannya,<br>bukan hanya tujuannya</h1>
    <p>Paket wisata privat dan sewa kendaraan dengan driver berpengalaman. Kami urus transport dan rute — Anda fokus menikmati perjalanan.</p>
    <div class="hero-ctas">
      <a class="btn" href="#paket">Lihat perjalanan</a>
      <a class="btn btn-ghost" href="{{ $wa }}" target="_blank" rel="noopener">Chat WhatsApp</a>
    </div>
    <div class="hero-stats">
      <div class="hero-stat">
        <strong>100+</strong>
        <span>Perjalanan / bulan</span>
      </div>
      <div class="hero-stat">
        <strong>Driver</strong>
        <span>Berpengalaman & ramah</span>
      </div>
      <div class="hero-stat">
        <strong>Jawa & Bali</strong>
        <span>Rute wisata utama</span>
      </div>
    </div>
  </div>
</section>

<section class="about" id="tentang">
  <div class="container about-grid">
    <div class="about-visual">
      <img src="{{ $img['tentang'] }}" alt="Perjalanan bersama Adsa" loading="lazy">
      <div class="about-badge">
        <strong>Driver & armada siap</strong>
        <span>Jemput di lokasi · antar pulang · rute fleksibel</span>
      </div>
    </div>
    <div class="about-copy">
      <div class="label">Tentang kami</div>
      <h2>Anda duduk tenang,<br>kami yang mengatur</h2>
      <p>Adsa Trans Wisata menyiapkan kendaraan, driver, dan susunan perjalanan untuk keluarga, sekolah, kantor, maupun grup privat.</p>
      <div class="features">
        <div class="feature">
          <div class="feature-num">01</div>
          <div>
            <strong>Driver berpengalaman</strong>
            <span>Tahu rute wisata Jawa & Bali, ramah, dan tepat waktu.</span>
          </div>
        </div>
        <div class="feature">
          <div class="feature-num">02</div>
          <div>
            <strong>Armada terawat</strong>
            <span>Mobil & van bersih, ber-AC, siap perjalanan jauh.</span>
          </div>
        </div>
        <div class="feature">
          <div class="feature-num">03</div>
          <div>
            <strong>Jadwal fleksibel</strong>
            <span>Rute dan waktu menyesuaikan kebutuhan grup Anda.</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="packages" id="paket">
  <div class="container">
    <div class="section-intro">
      <div class="label">Paket wisata</div>
      <h2>Pilihan perjalanan</h2>
      <p>Paket privat dan rombongan. Harga per orang sesuai ketentuan masing-masing paket.</p>
    </div>
    <div class="pkg-stack">
      @forelse($packages->where('unit','orang') as $i => $p)
      <article class="pkg">
        <div class="pkg-media">
          @if($p->photo)
            <img src="/uploads/{{ $p->photo }}" alt="{{ $p->name }}" loading="lazy">
          @else
            @php
              $fallbacks = [$img['temple'], $img['beach'], $img['nature'], $img['family'], $img['hotel']];
              $fb = $fallbacks[$i % count($fallbacks)];
            @endphp
            <img src="{{ $fb }}" alt="{{ $p->name }}" loading="lazy">
          @endif
        </div>
        <div class="pkg-body">
          <h3>{{ $p->name }}</h3>
          <div class="pkg-price">
            Rp{{ number_format($p->price, 0, ',', '.') }}
            <small>/ {{ $p->unit }}</small>
          </div>
          <a class="btn" href="#booking" onclick="document.getElementById('pilih').value='{{ $p->id }}'">Pesan perjalanan</a>
        </div>
      </article>
      @empty
      <p style="color:var(--gray)">Belum ada paket. Hubungi admin untuk penawaran khusus.</p>
      @endforelse
    </div>
  </div>
</section>

<section class="fleet" id="armada">
  <div class="container">
    <div class="section-intro">
      <div class="label">Armada</div>
      <h2>Sewa mobil dengan driver</h2>
      <p>Semua sewa sudah <strong>include BBM</strong> dan driver. Harga per hari; rute jauh bisa disesuaikan.</p>
    </div>
    <div class="fleet-grid">
      @forelse($packages->where('unit','hari') as $i => $p)
      <article class="fleet-card">
        <div class="media">
          @if($p->photo)
            <img src="/uploads/{{ $p->photo }}" alt="{{ $p->name }}" loading="lazy">
          @else
            @php
              $fleetFb = [$img['van'], $img['car'], $img['road'], $img['interior']];
              $ff = $fleetFb[$i % count($fleetFb)];
            @endphp
            <img src="{{ $ff }}" alt="{{ $p->name }}" loading="lazy">
          @endif
        </div>
        <div class="body">
          <h3>{{ $p->name }}</h3>
          <p style="margin-bottom:8px">
            @if(!empty($p->units))
              <span style="display:inline-block;background:#fef2f2;color:var(--red);font-size:12px;font-weight:600;padding:3px 8px;border-radius:3px;margin-right:6px">{{ $p->units }} unit</span>
            @endif
            <span style="display:inline-block;background:#ecfdf5;color:#047857;font-size:12px;font-weight:600;padding:3px 8px;border-radius:3px">Include BBM</span>
          </p>
          <p>
            {{ $p->price ? 'Rp'.number_format($p->price,0,',','.').' / hari' : 'Harga sesuai rute' }}
          </p>
          <a class="btn btn-line" href="#booking" onclick="document.getElementById('pilih').value='{{ $p->id }}'">Sewa mobil ini</a>
        </div>
      </article>
      @empty
      <p style="color:var(--gray)">Armada akan muncul di sini setelah ditambahkan di admin.</p>
      @endforelse
    </div>
  </div>
</section>

<section class="process" id="alur">
  <div class="container">
    <div class="section-intro">
      <div class="label">Cara kerja</div>
      <h2>Dari rencana sampai pulang</h2>
      <p>Proses singkat. Kami dampingi dari reservasi hingga Anda tiba kembali.</p>
    </div>
    <ol class="steps">
      <li class="step">
        <div class="step-n">01</div>
        <h3>Pilih</h3>
        <p>Tentukan paket atau armada, tanggal, dan jumlah peserta.</p>
      </li>
      <li class="step">
        <div class="step-n">02</div>
        <h3>Konfirmasi</h3>
        <p>Admin memastikan jadwal dan detail lewat WhatsApp.</p>
      </li>
      <li class="step">
        <div class="step-n">03</div>
        <h3>Berangkat</h3>
        <p>Kami jemput di titik yang disepakati, tepat waktu.</p>
      </li>
      <li class="step">
        <div class="step-n">04</div>
        <h3>Pulang</h3>
        <p>Setelah acara selesai, kami antar kembali dengan aman.</p>
      </li>
    </ol>
  </div>
</section>

<section class="booking" id="booking">
  <div class="container booking-layout">
    <div class="booking-copy">
      <div class="label">Reservasi</div>
      <h2>Kirim rencana Anda</h2>
      <p>Isi formulir singkat. Tim kami akan menghubungi via WhatsApp untuk konfirmasi ketersediaan dan detail.</p>
      <a class="btn" href="{{ $wa }}" target="_blank" rel="noopener">Langsung chat WhatsApp</a>
    </div>
    <form class="booking-form" method="post" action="/booking">
      @csrf
      @if($errors->any())
        <div class="form-error" role="alert">{{ $errors->first() }}</div>
      @endif
      <div class="field">
        <label for="name">Nama</label>
        <input id="name" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap">
      </div>
      <div class="field">
        <label for="phone">Nomor WhatsApp</label>
        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required placeholder="08xxxxxxxxxx">
      </div>
      <div class="field full">
        <label for="pilih">Paket / Armada</label>
        <select name="package" id="pilih">
          @foreach($packages as $p)
            <option value="{{ $p->id }}" @selected(old('package') == $p->id)>{{ $p->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="travel_date">Tanggal berangkat</label>
        <input id="travel_date" type="date" name="travel_date" value="{{ old('travel_date') }}" required>
      </div>
      <div class="field">
        <label for="qty">Jumlah orang / hari</label>
        <input id="qty" type="number" name="qty" min="1" value="{{ old('qty', 1) }}" required>
      </div>
      <div class="field full">
        <label for="notes">Catatan (opsional)</label>
        <textarea id="notes" name="notes" rows="3" placeholder="Titik jemput, preferensi, atau pertanyaan">{{ old('notes') }}</textarea>
      </div>
      <div class="full">
        <button type="submit" class="btn" style="width:100%">Kirim lewat WhatsApp</button>
      </div>
    </form>
  </div>
</section>

<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <h3>Adsa Trans Wisata</h3>
        <p>Perjalanan privat & rombongan yang nyaman. Driver berpengalaman, armada terawat, rute fleksibel.</p>
        <div class="footer-social">
          <a href="{{ $social['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram">
            <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
          </a>
          <a href="{{ $social['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook">
            <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          </a>
          <a href="{{ $social['tiktok'] }}" target="_blank" rel="noopener" aria-label="TikTok">
            <svg viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
          </a>
        </div>
      </div>
      <div>
        <h4>Navigasi</h4>
        <ul class="footer-links">
          <li><a href="#tentang">Tentang kami</a></li>
          <li><a href="#paket">Paket perjalanan</a></li>
          <li><a href="#armada">Sewa armada</a></li>
          <li><a href="#alur">Cara kerja</a></li>
          <li><a href="#booking">Reservasi</a></li>
        </ul>
      </div>
      <div>
        <h4>Kontak</h4>
        <ul class="footer-contact">
          <li><a href="{{ $wa }}" target="_blank" rel="noopener">WhatsApp: {{ $waNumber }}</a></li>
          <li><a href="{{ $social['instagram'] }}" target="_blank" rel="noopener">Instagram</a></li>
          <li><a href="{{ $social['facebook'] }}" target="_blank" rel="noopener">Facebook</a></li>
          <li><a href="{{ $social['tiktok'] }}" target="_blank" rel="noopener">TikTok</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; {{ date('Y') }} Adsa Trans Wisata</span>
      @if(is_file(public_path('uploads/kredit.json')))
        <span class="credits">
          Kredit foto:
          @foreach(json_decode(file_get_contents(public_path('uploads/kredit.json')), true) ?: [] as $k)
            <a href="{{ $k['url'] }}">{{ $k['oleh'] }}</a>@if(!$loop->last), @endif
          @endforeach
        </span>
      @else
        <span class="credits">Foto ilustrasi Unsplash · upload foto asli lewat admin</span>
      @endif
    </div>
  </div>
</footer>

@if($errors->any())
<script>location.hash = 'booking';</script>
@endif
</body>
</html>
