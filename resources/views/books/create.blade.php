<form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label for="title">Title:</label>
    <input type="text" name="title" value="{{ old('title') }}" required><br>
    @error('title')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="author">Author:</label>
    <input type="text" name="author" value="{{ old('author') }}" required><br>
    @error('author')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="category_id">Category:</label>
    <select name="category_id" required>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select><br>
    @error('category_id')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="quantity">Quantity:</label>
    <input type="number" name="quantity" value="{{ old('quantity') }}" required><br>
    @error('quantity')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="price">Price:</label>
    <input type="number" name="price" value="{{ old('price') }}" step="0.01" required><br>
    @error('price')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="description">Description:</label>
    <textarea name="description">{{ old('description') }}</textarea><br>
    @error('description')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <label for="image">Image:</label>
    <input type="file" name="image"><br>
    @error('imagepath')
        <div style="color: red;">{{ $message }}</div>
    @enderror

    <button type="submit">Add Book</button>
</form>
