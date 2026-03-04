@extends('layouts.master')

@section('title', 'Trang chủ')

@section('content')

<div class="text-center">
    <h1 class="fw-bold mb-3">Chào mừng đến Laravel App</h1>
    <p class="lead text-muted">Thực hành Blade Template & Layout chuyên nghiệp</p>

    <a href="/products" class="btn btn-primary btn-lg mt-3">
        Xem sản phẩm
    </a>
</div>

@endsection