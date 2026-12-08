 <form action="{{ route('books.update', $book->id) }}" method="POST">
     @csrf
     @method('PUT')
     <label for="title">Title:</label>
     <input type="text" name="title" value="{{ $book->title }}"><br>

     <label for="author">Author:</label>
     <input type="text" name="author" value="{{ $book->author }}"><br>


     <label for="category_id">Category:</label>
     <select name="category_id">
         @foreach ($categories as $category)
             <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                 {{ $category->name }}
             </option>
         @endforeach
     </select><br>

     <label for="quantity">Quantity:</label>
     <input type="number" name="quantity" value="{{ $book->quantity }}"><br>

     <label for="price">Price:</label>
     <input type="number" name="price" value="{{ $book->price }}"><br>

     <label for="description">Description:</label>
     <textarea name="description">{{ $book->description }}</textarea><br>

     <label for="imagepath">Image:</label>
     <input type="file" name="imagepath"><br>

     <button type="submit">Update Book</button>
 </form>
