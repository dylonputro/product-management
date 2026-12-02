@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Edit Produk</h1>

    <form action="{{ route('products.update', $product) }}" method="POST" class="rounded bg-white p-6 shadow">
        @csrf
        @method('PUT')
        @include('products._form')
    </form>
@endsection