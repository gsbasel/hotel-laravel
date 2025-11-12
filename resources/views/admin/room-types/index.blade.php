@use('Illuminate\Support\Str')
@extends('adminlte::page')

@section('title', 'Manajemen Tipe Kamar')

@section('content_header')
    <h1>Manajemen Tipe Kamar</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Tipe Kamar</h3>
        <a href="{{ route('admin.room-types.create') }}" class="btn btn-primary btn-sm float-right">
            <i class="fas fa-plus"></i> Tambah Tipe Kamar
        </a>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        @if ($roomTypes->isEmpty())
            <p>Belum ada data tipe kamar.</p>
        @else
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th style="width: 10px">#</th>
                    <th>Nama Tipe</th>
                    <th>Harga per Malam</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roomTypes as $index => $roomType)
                <tr>
                    <td>{{ $roomTypes->firstItem() + $index }}</td>
                    <td>{{ $roomType->name }}</td>
                    <td>Rp {{ number_format($roomType->price, 0, ',', '.') }}</td>
                    <td>{{ Str::limit($roomType->description, 50) }}</td>
                    <td>
                        <a href="{{ route('admin.room-types.edit', $roomType->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.room-types.destroy', $roomType->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus tipe kamar ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    <!-- /.card-body -->
    <div class="card-footer">
        {{ $roomTypes->links() }}
    </div>
</div>
<!-- /.card -->
@stop