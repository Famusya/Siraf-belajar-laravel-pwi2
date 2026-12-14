@extends('layouts.master')
@section('content')
<div class="container mt-">
    <div>
        <h1>Selamat Datang dihalaman produk</h1>
    </div>
    <div class="mb-1">
        <button type="button" class="btn btn-primary mb-3">Tambah Produk</button>
    </div>
    <div class=card>
        <div class="card-header fontsemibold">
            <h5 class="card-title">Daftar Produk</h5>
        </div>
        <div>
            <table class="table table-bodered table-light table-striped mb-0">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-striped">
                    @foreach ($dataproduk as $index => $produk)
                        <tr class="table-striped">
                            <td>{{ $produk['no']}}</td>
                            <td>{{ $produk['nama'] }}</td>
                            <td>{{ $produk['stok'] }}</td>
                            <td>Rp.{{ number_format($produk['harga'], 0, ',', '.') }}</td>
                            <td>
                                <button type="button" class="btn btn-warning">Edit</button>
                                <button type="button" class="btn btn-danger">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection