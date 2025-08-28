@extends('adminlte::page')

@section('title', 'Daftar Barang')

@section('content')
<div class="container pt-4">
    <h2>Tambah Barang Baru</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('items.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="kode_barang">Kode Barang:</label>
            <input type="text" name="kode_barang" id="kode_barang" class="form-control" value="{{ old('kode_barang') }}">
        </div>

        <div class="form-group">
            <label for="nama_barang">Nama Barang:</label>
            <input type="text" name="nama_barang" id="nama_barang" class="form-control" value="{{ old('nama_barang') }}">
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi:</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-group">
            <label for="stok">Stok:</label>
            <input name="stok" id="stok" class="form-control">{{ old('stok') }}</input>
        </div>

        <div class="form-group">
            <label for="satuan">Satuan:</label>
            <input name="satuan" id="satuan" class="form-control">{{ old('satuan', ) }}</input>
        </div>

        <div class="form-group">
            <label for="harga">Harga:</label>
            <input name="harga" id="harga" class="form-control">{{ old('harga',) }}</input>
        </div>

          <div class="form-group">
            <label for="category_id">Kategori:</label>
            <select name="category_id" id="category_id" class="form-control">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
