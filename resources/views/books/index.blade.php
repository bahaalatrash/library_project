<table>
    <th>
        <tr>
            <td>Title</td>
            <td>Author</td>
            <td>Description</td>
            <td>Category</td>
            <td>Available</td>
            <td>Price</td>
            <td>Actions</td>

        </tr>
    </th>
    <tbody>
        @foreach ($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->description }}</td>
                <td>{{ $book->category->name }}</td>
                <td>{{ $book->available_quantity }}</td>
                <td>{{ $book->price }}</td>
                <td>
                    <a href="{{ route('books.show', $book->id) }}">View</a>
                    <a href="{{ route('books.edit', $book->id) }}">Edit</a>
                    <form action="{{ route('books.destroy', $book->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<a href="{{ route('books.create') }}">add book</a>
