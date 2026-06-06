@extends('layouts.main')
@include('modal.wishlist')
@include('modal.createProduct')
@include('modal.updateProduct')

@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-between mb-3 align-items-center">
            <h3 class="mb-4">Daftar Sepatu</h3>
            @if(auth()->check() && auth()->user()->isAdmin())
                <button type="button" class="btn btn-primary" 
                    data-bs-toggle="modal"
                    data-bs-target="#tambahProdukModal">
                    Tambah Produk
                </button>
            @endif
        </div>
        @csrf
        <div class="row g-3">
            <div class="row" id="container-barang">
                @foreach ($products as $item)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body d-flex flex-column">
                                <img src="{{ asset('storage/' . $item->product_image) }}" 
                                    class="card-img-top mb-3"
                                    alt="{{ $item->product_name }}" 
                                    style="height: 200px; object-fit: cover;">
                                <h5 class="card-title">{{ $item->product_name }}</h5>
                                <p class="card-text mb-1"><strong>Brand:</strong> {{ $item->brand->nama_brand ?? '-' }}</p>
                                <p class="card-text mb-1"><strong>Kategori:</strong> {{ $item->category->category_name ?? '-' }}</p>
                                <p class="card-text harga-text text-danger mb-1">
                                    Harga: Rp {{ number_format($item->product_price, 0, ',', '.') }}
                                </p>
                                <p class="card-text stok-text mb-3">Stok: {{ $item->product_stock }}</p>
                                <div class="d-flex gap-2 mt-auto">
                                    @if(auth()->check() && auth()->user()->isAdmin())
                                        <button class="btn btn-primary btn-sm w-100" 
                                            data-bs-toggle="modal"
                                            data-bs-target="#editProdukModal{{ $item->product_id }}">
                                            Update
                                        </button>
                                        <form action="{{ route('products.destroy', $item->product_id) }}" 
                                            method="POST" class="w-100 m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100">Hapus</button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary btn-sm w-100 btn-wishlist" 
                                            data-bs-toggle="modal"
                                            data-bs-target="#wishlistModal">
                                            Tambah ke Wishlist
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection