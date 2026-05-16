@extends('layouts.app')

@section('content')

<h1 class="text-5xl font-bold mb-10 gold text-center">
    PRODUCT CATALOG
</h1>

<div class="grid grid-cols-3 gap-8">

@foreach($products as $product)

<div class="card rounded-3xl p-5 shadow-2xl">

    <img src="/products/{{ $product->image }}"
         class="w-full h-64 object-cover rounded-2xl">

    <h2 class="text-2xl font-bold mt-5">
        {{ $product->name }}
    </h2>

    <p class="text-yellow-400">
        {{ $product->category->name }}
    </p>

    <p class="text-3xl font-bold mt-3">
        Rp. {{ number_format($product->price) }}
    </p>

    <p class="mt-2">
        Stock: {{ $product->stock }}
    </p>

    @if($product->stock <= 0)
        <div class="bg-red-500 p-3 rounded mt-4">
            Barang sudah habis, silahkan tunggu restock.
        </div>
    @endif

</div>

@endforeach

</div>

@endsection