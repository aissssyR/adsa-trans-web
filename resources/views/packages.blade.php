@extends('layout')
@section('body')
<div class="wrap">
<p><a href="/admin">Kembali ke booking</a></p>
@if(session('ok'))<p class="note">{{ session('ok') }}</p>@endif
@if($errors->any())<p class="note">{{ $errors->first() }}</p>@endif
<h2>Logo dan foto halaman depan</h2>
@include('logo')
<form method="post" action="/admin/logo" enctype="multipart/form-data">@csrf<select name="slot"><option value="logo">Logo</option><option value="hero">Foto utama</option><option value="tentang">Foto tentang kami</option></select><input type="file" name="logo" required><button>Upload</button></form>
<h2>Paket</h2>
@foreach($packages->push(new \App\Models\Package) as $p)
<div class="list">
  <form method="post" action="/admin/paket{{ $p->exists ? '/'.$p->id : '' }}" enctype="multipart/form-data">@csrf
    @if($p->exists) @method('PATCH') @endif
    <input name="name" value="{{ $p->name }}" placeholder="Nama paket baru" required>
    <input type="number" name="price" value="{{ $p->price }}" placeholder="Harga" required>
    <select name="unit"><option @selected($p->unit==='orang')>orang</option><option @selected($p->unit==='hari')>hari</option></select>
    <input type="file" name="photo">
    <button>{{ $p->exists ? 'Simpan' : 'Tambah paket' }}</button>
  </form>
  @if($p->exists)<form method="post" action="/admin/paket/{{ $p->id }}">@csrf @method('DELETE')<button>Hapus</button></form>@endif
</div>
@endforeach
</div>
@endsection
