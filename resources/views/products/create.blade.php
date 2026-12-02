@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Tambah Produk</h1>

    <form action="{{ route('products.store') }}" method="POST" class="rounded bg-white p-6 shadow">
        @csrf
        @include('products._form')
    </form>
@endsection