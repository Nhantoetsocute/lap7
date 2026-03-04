@extends('layouts.master')

@section('title', 'Bảng cửu chương')

@section('content')

@if(isset($error))
    <div class="alert alert-danger shadow">
        {{ $error }}
    </div>
@else

<div class="card shadow border-0">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0">Bảng cửu chương {{ $n }}</h4>
    </div>

    <div class="card-body">

        <ul class="list-group list-group-flush">
            @for($i = 1; $i <= 10; $i++)
                <li class="list-group-item">
                    {{ $n }} x {{ $i }} = 
                    <strong>{{ $n * $i }}</strong>
                </li>
            @endfor
        </ul>

    </div>
</div>

@endif

@endsection