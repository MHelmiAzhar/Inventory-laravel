@extends('adminlte::page')

@section('title', 'Daftar Kategori')

@section('content_header')
    <h1>Edit Kategori</h1>
@stop

@section('content')
    <a href="{{ route('categories.index') }}" class="btn btn-primary mb-3">Kembali</a>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nama_kategori">Nama Kategori:</label>
            <input type="text" name="nama_kategori" class="form-control" value="{{ $category->nama_kategori }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
    </form>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
