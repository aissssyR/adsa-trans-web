@extends('layout')
@section('body')
<div class="wrap">
<h2>Kelola booking</h2>
<p><a href="/admin/paket">Kelola paket dan logo</a></p>
@if(session('ok'))<p class="note">{{ session('ok') }}</p>@endif
@if($errors->any())<p class="note">{{ $errors->first() }}</p>@endif
<form><input name="q" value="{{ request('q') }}" placeholder="Cari nama atau kode, lalu Enter"></form>
<div class="scroll"><table>
<tr><th>Pemesan</th><th>Perjalanan</th><th>Status, harga satuan, dibayar</th><th>Invoice</th></tr>
@forelse($bookings as $b)
<tr>
  <td><b>{{ $b->name }}</b><br>{{ $b->phone }}<br><small>{{ $b->code }}</small></td>
  <td>{{ $b->package }}<br>{{ $b->travel_date->format('d/m/Y') }}, {{ $b->qty }} {{ $b->unit }}<br><small>{{ $b->notes }}</small></td>
  <td><form method="post" action="/admin/booking/{{ $b->id }}">@csrf @method('PATCH')
    <select name="status">@foreach(['baru','dikonfirmasi','lunas','selesai','batal'] as $s)<option @selected($b->status===$s)>{{ $s }}</option>@endforeach</select>
    <input type="number" name="price" value="{{ $b->price }}" aria-label="Harga satuan">
    <input type="number" name="paid" value="{{ $b->paid }}" aria-label="Sudah dibayar">
    <button>Simpan</button></form></td>
  <td><a class="btn" href="/admin/booking/{{ $b->id }}/invoice">Buka</a><br><br><a class="btn" href="/admin/booking/{{ $b->id }}/kirim" target="_blank">Kirim ke WA</a></td>
</tr>
@empty
<tr><td colspan="4">Belum ada booking.</td></tr>
@endforelse
</table></div>
{{ $bookings->links('pagination::simple-default') }}
</div>
@endsection
