@extends('layouts.app')

@section('content')
<h2>Data Dosen</h2>
<a href="{{ route('dosen.create') }}" class="btn btn-success mb-3">Tambah Dosen</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIP</th>
            <th>Email</th>
            <th>Departemen</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($dosen as $d)
        <tr>
            <td>{{ $d->nama }}</td>
            <td>{{ $d->nip }}</td>
            <td>{{ $d->email }}</td>
            <td>{{ $d->departemen }}</td>
            <td>
                <a href="{{ route('dosen.show', $d->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('dosen.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('dosen.destroy', $d->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $dosen->links() }}
@endsection
