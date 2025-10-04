@extends('layouts.app')

@section('content')
<h1 class="mb-4">Dashboard</h1>
<p>Selamat datang di Sistem FRS 🎉</p>

<div class="d-flex gap-2">
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary">Kelola Mahasiswa</a>
    <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kelola Dosen</a>
    <a href="{{ route('matkul.index') }}" class="btn btn-success">Kelola Matkul</a>
</div>
@endsection
