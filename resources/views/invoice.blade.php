@extends('layout')
@section('body')
@php $rp = fn($n) => 'Rp'.number_format($n,0,',','.'); @endphp
<div class="wrap" style="max-width:720px;background:#fff">
  @include('logo')
  <h2>Adsa Trans Wisata</h2>
  <p>Invoice <b>INV-{{ $b->code }}</b><br>Tanggal {{ now('Asia/Jakarta')->format('d/m/Y') }}</p>
  <p>Kepada: {{ $b->name }} ({{ $b->phone }})</p>
  <table>
    <tr><th>Layanan</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr>
    <tr><td>{{ $b->package }}<br><small>Berangkat {{ $b->travel_date->format('d/m/Y') }}</small></td><td>{{ $b->qty }} {{ $b->unit }}</td><td>{{ $rp($b->price) }}</td><td>{{ $rp($b->total) }}</td></tr>
  </table>
  <p>Total: <b>{{ $rp($b->total) }}</b><br>Dibayar: {{ $rp($b->paid) }}<br>Sisa: <b>{{ $rp($b->due) }}</b></p>
  <p>Pembayaran ke {{ config('adsa.bank') }}</p>
  <p class="noprint"><button onclick="print()">Cetak / simpan PDF</button></p>
</div>
@endsection
