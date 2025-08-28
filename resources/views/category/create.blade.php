@extends('adminlte::page')

@section('title', 'Daftar Barang')

@section('content')
    <div class="container pt-4">
        <h2>Tambah Kategori</h2>
        <a href="{{ route('categories.index') }}" class="btn btn-primary mb-3">Kembali</a>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama_kategori">Nama Kategori:</label>
                <input type="text" name="nama_kategori" required class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
        </form>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
