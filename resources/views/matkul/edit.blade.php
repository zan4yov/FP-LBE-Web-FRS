@extends('layouts.app')

@section('content')
<h2>Edit Mata Kuliah</h2>

<form action="{{ route('matkul.update', $matkul->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Kode Matkul</label>
        <input type="text" name="kode_matkul" value="{{ $matkul->kode_matkul }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Nama Matkul</label>
        <input type="text" name="nama_matkul" value="{{ $matkul->nama_matkul }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>SKS</label>
        <input type="number" name="sks" value="{{ $matkul->sks }}" class="form-control" required>
    </div>
    <button class="btn btn-primary">Update</button>
</form>
@endsection
