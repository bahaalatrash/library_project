<form action="{{ route('books.store') }}" method="POST">
    @csrf
    <label for="title">Title:</label>
    <input type="text" name="title" required><br>

    <label for="author">Author:</label>
    <input type="text" name="author" required><br>


    <label for="category_id">Category:</label>
    <select name="category_id" required>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach
    </select><br>

    <label for="quantity">Quantity:</label>
    <input type="number" name="quantity" required><br>

    <label for="price">Price:</label>
    <input type="number" name="price" step="0.01" required><br>

    <label for="description">Description:</label>
    <textarea name="description" ></textarea><br>

    <label for="imagepath">Image:</label>
    <input type="file" name="imagepath" ><br>

    <button type="submit">Add Book</button>
</form>
