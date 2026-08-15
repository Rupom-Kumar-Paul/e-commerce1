<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
</head>
<body>

<h1>Category List</h1>

<a href="{{ route('categories.create') }}">
    Add Category
</a>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Action</th>
    </tr>

    @forelse($categories as $category)

        <tr>

            <td>{{ $category->id }}</td>

            <td>{{ $category->name }}</td>

            <td>{{ $category->description }}</td>

            <td>

                <a href="{{ route('categories.edit', $category) }}">
                    Edit
                </a>

                <form
                    action="{{ route('categories.destroy', $category) }}"
                    method="POST"
                    style="display:inline;"
                >

                    @csrf
                    @method('DELETE')

                    <button type="submit">
                        Delete
                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="4">
                No categories found.
            </td>
        </tr>

    @endforelse

</table>

</body>
</html>