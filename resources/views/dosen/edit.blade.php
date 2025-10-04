@extends('layouts.app')

@section('content')
<h2>Edit Dosen</h2>

<form action="{{ route('dosen.update', $dosen->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="{{ $dosen->nama }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>NIP</label>
        <input type="text" name="nip" value="{{ $dosen->nip }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ $dosen->email }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Departemen</label>
        <input type="text" name="departemen" value="{{ $dosen->departemen }}" class="form-control" required>
    </div>
    <button class="btn btn-primary">Update</button>
</form>
@endsection
