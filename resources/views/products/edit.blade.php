<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h1>Edit Product</h1>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form
    action="{{ route('products.update', $product) }}"
    method="POST"
>

    @csrf
    @method('PUT')

    <div>
        <label>Product Name</label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $product->name) }}"
        >
    </div>

    <br>

    <div>
    <label>Category</label>

    <select name="category_id">

        <option value="">Select Category</option>

        @foreach($categories as $category)

            <option
                value="{{ $category->id }}"
                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
            >
                {{ $category->name }}
            </option>

        @endforeach

    </select>
</div>

<br>

    <div>
        <label>Price</label>

        <input
            type="number"
            name="price"
            step="0.01"
            value="{{ old('price', $product->price) }}"
        >
    </div>

    <br>

    <div>
        <label>Description</label>

        <textarea name="description">{{ old('description', $product->description) }}</textarea>
    </div>

    <br>

    <div>
        <label>Stock</label>

        <input
            type="number"
            name="stock"
            value="{{ old('stock', $product->stock) }}"
        >
    </div>

    <br>

    <button type="submit">
        Update Product
    </button>

</form>

<br>

<a href="{{ route('products.index') }}">
    Back to Products
</a>

</body>
</html>