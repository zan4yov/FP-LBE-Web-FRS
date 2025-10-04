@extends('layouts.app')

@section('content')
<h2>Data Mata Kuliah</h2>
<a href="{{ route('matkul.create') }}" class="btn btn-success mb-3">Tambah Matkul</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Matkul</th>
            <th>SKS</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($matkul as $m)
        <tr>
            <td>{{ $m->kode_matkul }}</td>
            <td>{{ $m->nama_matkul }}</td>
            <td>{{ $m->sks }}</td>
            <td>
                <a href="{{ route('matkul.show', $m->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('matkul.edit', $m->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('matkul.destroy', $m->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $matkul->links() }}
@endsection
