
@extends('layouts.master')

@section('content')
<h1>Daftar produk kami</h1>
<hr>
@if (session('message'))
<div class="alert alert-success">{{session('message')}}</div>
@endif

<a href="/product/addProduct" class="btn btn-primary mb-3">Tambah Data</a>
<div class="card">
    <div class="card-header">
        Produk Kami
    </div>
    <div class="alert alert-primary">
        <b>Nama Toko : </b> {{$data_toko['nama_toko']}}
        <br>
        <b>Alamat Toko : </b> {{$data_toko['alamat_toko']}}
        <br>
        <b>Status Toko : </b> {{$data_toko['status_toko']}}
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Produk</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data_produk as $item)
                <tr>
                    <th scope="row">{{$loop->iteration}}</th>
                    <td>{{$item->name_product}}</td>
                    <td>{{$item->stock_product}}</td>
                    <td>Rp. {{ number_format($item->price_product, 0, ',', '.') }}</td>
                    <td>{{$item->desc_product}}</td>
                    <td>
                        <button type="button" class="btn btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteModal{{ $item->id_product }}">
                            Delete
                        </button>
                        <!-- Tombol Hapus yang sudah ada -->

                        <a href="/product/{{$item->id_product}}/edit"
                           class="btn btn-warning">Edit</a>

                        <a href="/product/{{$item->id_product}}"
                           class="btn btn-info">Detail</a>
                    </td>
                </tr>
                @endforeach

                @foreach ($data_produk as $item)
                <div class="modal fade" id="deleteModal{{ $item->id_product }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">Konfirmasi Hapus</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                Apakah kamu yakin ingin menghapus produk
                                <b>{{ $item->name_product }}</b>?
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                    Batal
                                </button>

                                <form action="/product/{{ $item->id_product }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Hapus Data
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach

            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $data_produk->links('pagination::bootstrap-5') }}

            <p>Halaman: {{ $data_produk->currentPage() }}</p>
            <p>Jumlah Data: {{ $data_produk->total() }}</p>
            <p>Data Per Halaman: {{ $data_produk->perPage() }}</p>
        </div>
    </div>
</div>
@endsection
