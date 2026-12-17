@extends('layout') @section('isi')
<form class="box" method="post" action="/login">@csrf<label>Password admin<input type="password" name="password" required></label><button>Masuk</button></form>
@endsection
