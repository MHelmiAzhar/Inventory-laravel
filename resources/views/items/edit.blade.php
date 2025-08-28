@extends('adminlte::page')

@section('title', 'Daftar Kategori')

@section('content')
    <div class="container pt-4">
        <h2>Edit Barang</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('items.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="kode_barang">Kode Barang:</label>
                <input type="text" name="kode_barang" id="kode_barang" class="form-control" value="{{ old('kode_barang', $item->kode_barang) }}">
            </div>

            <div class="form-group">
                <label for="nama_barang">Nama Barang</label>
                <input type="text" name="nama_barang" id="nama_barang" class="form-control" step="0.01" value="{{ old('nama_barang', $item->nama_barang) }}">
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi:</label>
                <textarea name="deskripsi" id="deskripsi" class="form-control" >{{ old('deskripsi', $item->deskripsi) }}</textarea>
            </div>

            <div class="form-group">
                <label for="stok">Stok:</label>
                <input name="stok" id="stok" class="form-control" value="{{ old('stok', $item->stok) }}">
            </div>

            <div class="form-group">
                <label for="satuan">Satuan:</label>
                <input name="satuan" id="satuan" class="form-control" value="{{ old('satuan', $item->satuan) }}"></input>
            </div>
            <div class="form-group">
                <label for="harga">Harga:</label>
                <input name="harga" id="harga" class="form-control" value="{{ old('harga', $item->harga) }}"></input>
            </div>

            <div class="form-group">
                <label for="category_id">Kategori:</label>
                <select name="category_id" id="category_id" class="form-control">
                    @foreach ($categories as $kategori)
                        <option value="{{ $kategori->id }}" {{ old('category_id', $item->category_id) == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Perbarui</button>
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
