<form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label for="title">Title:</label>
    <input type="text" name="title" value="{{ old('title', $book->title) }}"><br>
    @error('title')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="author">Author:</label>
    <input type="text" name="author" value="{{ old('author', $book->author) }}"><br>
    @error('author')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="category_id">Category:</label>
    <select name="category_id">
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select><br>
    @error('category_id')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="quantity">Quantity:</label>
    <input type="number" name="quantity" value="{{ old('quantity', $book->quantity) }}"><br>
    @error('quantity')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="price">Price:</label>
    <input type="number" name="price" value="{{ old('price', $book->price) }}"><br>
    @error('price')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="description">Description:</label>
    <textarea name="description">{{ old('description', $book->description) }}</textarea><br>
    @error('description')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="image">Image:</label>
    <input type="file" name="image"><br>
    @error('image_path')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <button type="submit">Update Book</button>
</form>
