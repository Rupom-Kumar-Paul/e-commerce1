<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
</head>
<body>

<h1>Edit Category</h1>

@if($errors->any())

    <ul>

        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach

    </ul>

@endif

<form
    action="{{ route('categories.update', $category) }}"
    method="POST"
>

    @csrf
    @method('PUT')

    <div>

        <label>Category Name</label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $category->name) }}"
        >

    </div>

    <br>

    <div>

        <label>Description</label>

        <textarea name="description">{{ old('description', $category->description) }}</textarea>

    </div>

    <br>

    <button type="submit">
        Update Category
    </button>

</form>

<br>

<a href="{{ route('categories.index') }}">
    Back to Categories
</a>

</body>
</html>