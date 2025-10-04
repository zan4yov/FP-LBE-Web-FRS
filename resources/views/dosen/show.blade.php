@extends('layouts.app')

@section('content')
<h2>Detail Dosen</h2>

<table class="table">
    <tr><td>Nama</td><td>{{ $dosen->nama }}</td></tr>
    <tr><td>NIP</td><td>{{ $dosen->nip }}</td></tr>
    <tr><td>Email</td><td>{{ $dosen->email }}</td></tr>
    <tr><td>Departemen</td><td>{{ $dosen->departemen }}</td></tr>
</table>

<a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
