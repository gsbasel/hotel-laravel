@extends('adminlte::page')

@section('title', 'Edit Tipe Kamar')

@section('content_header')
    <h1>Edit Tipe Kamar</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Tipe Kamar</h3>
    </div>
    <!-- /.card-header -->
    <form action="{{ route('admin.room-types.update', $roomType->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="name">Nama Tipe Kamar</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Contoh: Standard Room" value="{{ old('name', $roomType->name) }}" required>
                @error('name')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="form-group">
                <label for="price">Harga per Malam</label>
                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" id="price" placeholder="Contoh: 250000" value="{{ old('price', $roomType->price) }}" required>
                @error('price')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description" rows="3">{{ old('description', $roomType->description) }}</textarea>
                @error('description')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer">
            <a href="{{ route('admin.room-types.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary float-right">Perbarui</button>
        </div>
    </form>
</div>
<!-- /.card -->
@stop