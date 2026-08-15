<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
</head>
<body>

<h1>Add Category</h1>

@if($errors->any())

    <ul>

        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach

    </ul>

@endif

<form
    action="{{ route('categories.store') }}"
    method="POST"
>

    @csrf

    <div>

        <label>Category Name</label>

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
        >

    </div>

    <br>

    <div>

        <label>Description</label>

        <textarea name="description">{{ old('description') }}</textarea>

    </div>

    <br>

    <button type="submit">
        Save Category
    </button>

</form>

<br>

<a href="{{ route('categories.index') }}">
    Back to Categories
</a>

</body>
</html>