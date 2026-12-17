<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Adsa Trans Wisata</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,800&display=swap" rel="stylesheet">
<style>
:root{--sea:#c8102e;--sun:#c8102e;--ink:#241a1b;--mist:#fff}
*{box-sizing:border-box}body{margin:0;font:16px/1.6 'Bricolage Grotesque',sans-serif;background:var(--mist);color:var(--ink)}
.wrap{max-width:1060px;margin:auto;padding:20px}header{background:var(--sea);color:#fff}header b{font-size:1.3rem}
h1{font-size:clamp(2.2rem,6vw,4rem);line-height:1.05;margin:24px 0}
.hero{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:32px;align-items:center;padding-bottom:40px}
.ticket{background:#fff;color:var(--ink);padding:24px;border-radius:18px;border-top:14px dashed var(--sun)}
input,select,textarea{width:100%;padding:10px;margin:4px 0 10px;border:1px solid #e3a5ad;border-radius:8px;font:inherit}
button,.btn{background:var(--sun);color:#fff;border:0;border-radius:8px;padding:10px 18px;font:800 1rem inherit;font-family:inherit;cursor:pointer;text-decoration:none}
.list{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 0;border-bottom:2px dashed #e3a5ad}
.note{background:#fdecee;color:var(--ink);padding:12px;border-radius:8px}
.scroll{overflow-x:auto}table{width:100%;border-collapse:collapse;background:#fff}td,th{padding:10px;border-bottom:1px solid #f2d5d9;text-align:left;vertical-align:top}
td input,td select{min-width:110px}
@media print{.noprint{display:none}body{background:#fff}}
</style>
</head>
<body>@yield('body')</body>
</html>
