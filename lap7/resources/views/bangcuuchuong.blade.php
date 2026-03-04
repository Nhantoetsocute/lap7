@extends('layouts.master')

@section('title', 'Bảng cửu chương')

@section('content')

<h2 class="mb-4">Bảng cửu chương {{ $n }}</h2>

<ul class="list-group col-md-6">
    @foreach($result as $row)
        <li class="list-group-item">{{ $row }}</li>
    @endforeach
</ul>

@endsection