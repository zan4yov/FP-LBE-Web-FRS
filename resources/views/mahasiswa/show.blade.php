@extends('layouts.app')

@section('content')
<h2>Detail Mahasiswa</h2>

<table class="table">
    <tr>
        <td>Nama</td>
        <td>{{ $mahasiswa->nama }}</td>
    </tr>
    <tr>
        <td>NIM</td>
        <td>{{ $mahasiswa->nim }}</td>
    </tr>
    <tr>
        <td>Email</td>
        <td>{{ $mahasiswa->email }}</td>
    </tr>
    <tr>
        <td>Jurusan</td>
        <td>{{ $mahasiswa->jurusan }}</td>
    </tr>
</table>
<a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
