@extends('layouts.master')

@section('title', 'Welcome')

@section('content')
    <h1>
        Xin chào {{ $name }}, {{ $age }} tuổi
    </h1>
    <p>Trường: {{ $school }}</p>
@endsection