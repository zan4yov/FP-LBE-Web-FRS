@extends('layouts.app')

@section('content')
<h2>Detail Mata Kuliah</h2>

<table class="table">
    <tr><td>Kode</td><td>{{ $matkul->kode_matkul }}</td></tr>
    <tr><td>Nama Matkul</td><td>{{ $matkul->nama_matkul }}</td></tr>
    <tr><td>SKS</td><td>{{ $matkul->sks }}</td></tr>
</table>

<a href="{{ route('matkul.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
