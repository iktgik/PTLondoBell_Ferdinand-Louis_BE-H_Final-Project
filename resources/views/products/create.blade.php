@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto card p-10 rounded-3xl">

<h1 class="text-4xl font-bold gold mb-8">
    ADD PRODUCT
</h1>

<form action="/admin/products" method="POST" enctype="multipart/form-data">
@csrf

<div class="mb-5">
    <label>Category</label>

    <select name="category_id" class="w-full p-4 rounded text-black">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-5">
    <label>Product Name</label>
    <input type="text" name="name"
           class="w-full p-4 rounded text-black">
</div>

<div class="mb-5">
    <label>Price</label>
    <input type="number" name="price"
           class="w-full p-4 rounded text-black">
</div>

<div class="mb-5">
    <label>Stock</label>
    <input type="number" name="stock"
           class="w-full p-4 rounded text-black">
</div>

<div class="mb-5">
    <label>Image</label>
    <input type="file" name="image"
           class="w-full p-4 rounded bg-white text-black">
</div>

<button class="bg-yellow-500 px-8 py-4 rounded-xl text-black font-bold">
    SAVE PRODUCT
</button>

</form>

</div>

@endsection