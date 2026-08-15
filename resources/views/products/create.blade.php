<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h1>Add Product</h1>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('products.store') }}" method="POST">

    @csrf

    <div>
        <label>Product Name</label>

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
        >
    </div>

    <br>

    <div>
        <label>Price</label>

        <input
            type="number"
            name="price"
            step="0.01"
            value="{{ old('price') }}"
        >
    </div>

    <br>

    <div>
        <label>Description</label>

        <textarea name="description">{{ old('description') }}</textarea>
    </div>

    <br>

    <div>
        <label>Stock</label>

        <input
            type="number"
            name="stock"
            value="{{ old('stock') }}"
        >
    </div>

    <br>

    <button type="submit">
        Save Product
    </button>

</form>

<br>

<a href="{{ route('products.index') }}">
    Back to Products
</a>

</body>
</html>