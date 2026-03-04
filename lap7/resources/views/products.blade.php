@extends('layouts.master')

@section('title', 'Danh sách sản phẩm')

@section('content')

<div class="card shadow-lg border-0">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Danh sách sản phẩm</h4>
    </div>

    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tên sản phẩm</th>
                    <th class="text-end">Giá</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $index => $product)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $product['name'] }}
                            @if($product['price'] > 10000000)
                                <span class="badge bg-danger ms-2">VIP</span>
                            @endif
                        </td>

                        <td class="text-end">
                            <span class="{{ $product['price'] > 10000000 ? 'text-danger fw-bold' : '' }}">
                                {{ number_format($product['price']) }} VNĐ
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>

@endsection