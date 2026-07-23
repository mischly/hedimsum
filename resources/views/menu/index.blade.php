@extends('layouts.app')

@section('title', 'Menu - He Dimsum')
@section('page-title', 'MENU')

@section('styles')
<style>
    .search-box {
        padding: 16px;
    }
    .search-box .input-group-text {
        background: #fff;
        border-right: none;
    }
    .search-box input {
        border-left: none;
    }
    .search-box input:focus {
        box-shadow: none;
    }

    .filter-tabs {
        display: flex;
        gap: 10px;
        padding: 0 16px 16px;
        overflow-x: auto;
    }
    .filter-tab {
        border: 1px solid #ccc;
        border-radius: 20px;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        text-decoration: none;
        color: #333;
    }
    .filter-tab.active {
        background: #D0021B;
        color: #fff;
        border-color: #D0021B;
    }

    .category-heading {
        text-align: center;
        margin: 20px 0;
    }
    .category-heading .main {
        color: #D0021B;
        font-weight: 900;
        font-size: 24px;
        display: block;
    }
    .category-heading .cursive {
        font-family: 'Pacifico', cursive;
        color: #F5A623;
        font-size: 26px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        padding: 0 16px 24px;
    }
    .product-card {
        text-align: center;
        font-size: 11px;
    }
    .product-card .img-wrap {
        position: relative;
        margin-bottom: 6px;
    }
    .product-card img {
        width: 100%;
        height: 90px;
        object-fit: cover;
        border-radius: 10px;
    }
    .product-badge {
        position: absolute;
        top: 4px;
        left: 4px;
        background: #D0021B;
        color: #fff;
        font-size: 8px;
        padding: 2px 6px;
        border-radius: 10px;
        font-weight: 700;
    }
    .product-name {
        font-weight: 600;
        margin-bottom: 2px;
    }
    .product-price-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .product-price {
        font-weight: 700;
        font-size: 11px;
    }
    .btn-add {
        background: #D0021B;
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }
    #loginRequiredModal .modal-dialog {
    display: flex;
    align-items: center;
    min-height: calc(100% - 1rem);
    margin: 0.5rem auto;
    }
</style>
@endsection

@section('content')

{{-- SEARCH --}}
<div class="search-box">
    <form method="GET" action="{{ route('menu.index') }}">
        <input type="hidden" name="filter" value="{{ $filter }}">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control" placeholder="Cari produk" value="{{ $search }}" onchange="this.form.submit()">
        </div>
    </form>
</div>

{{-- FILTER TABS --}}
<div class="filter-tabs">
    <a href="{{ route('menu.index', ['filter' => 'all', 'search' => $search]) }}" class="filter-tab {{ $filter == 'all' ? 'active' : '' }}">Semua produk</a>
    <a href="{{ route('menu.index', ['filter' => 'dimsum', 'search' => $search]) }}" class="filter-tab {{ $filter == 'dimsum' ? 'active' : '' }}">Dimsum</a>
    <a href="{{ route('menu.index', ['filter' => 'minuman', 'search' => $search]) }}" class="filter-tab {{ $filter == 'minuman' ? 'active' : '' }}">Minuman</a>
</div>

<hr style="border-top: 2px solid #F5A623; margin: 0;">

{{-- SECTIONS PER KATEGORI --}}
@foreach ($categories as $category)
    @if ($category->products->count() > 0)
        <div class="category-heading">
            @php
                $parts = explode(' ', $category->name, 2);
            @endphp
            <span class="main">{{ strtoupper($parts[0]) }}</span>
            <span class="cursive">{{ $parts[1] ?? '' }}</span>
        </div>

        <div class="product-grid">
            @foreach ($category->products as $product)
                <div class="product-card">
                    <div class="img-wrap">
                        <span class="product-badge">{{ $category->group == 'dimsum' ? 'Original' : 'Minuman' }}</span>
                        <img src="{{ asset('images/'.$product->image) }}" alt="{{ $product->name }}">
                    </div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-price-row">
                        <span class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <button
                            class="btn-add btn-add-to-cart"
                            data-id="{{ $product->id }}"
                            data-name="{{ $product->name }}"
                        >
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endforeach

{{-- MODAL LOGIN DIPERLUKAN --}}
<div class="modal fade" id="loginRequiredModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 320px;">
        <div class="modal-content" style="border-radius: 14px; text-align:center; padding: 20px;">
            <div class="mb-3">
                <div style="width:60px;height:60px;background:#F5A623;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                    <i class="bi bi-exclamation-lg text-white" style="font-size:28px;"></i>
                </div>
            </div>
            <h5 class="fw-bold">Login Diperlukan</h5>
            <p style="font-size:13px; color:#555;">Untuk melakukan pesanan, silahkan login terlebih dahulu</p>
            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm px-3">Login Sekarang</a>
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Nanti Saja</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const isLoggedIn = @json(auth()->check());

    document.querySelectorAll('.btn-add-to-cart').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!isLoggedIn) {
                const modal = new bootstrap.Modal(document.getElementById('loginRequiredModal'));
                modal.show();
                return;
            }

            const name = btn.dataset.name;
            alert('"' + name + '" berhasil ditambahkan ke keranjang!');

            // TODO: ganti alert ini dengan request AJAX ke CartController kalau sudah siap
        });
    });
</script>
@endsection