@extends('layouts.app')

@section('title', 'Edit Book | Library Hub')
@section('project_name', 'Central Library')

@section('content')
    @php
        $currentImage = !empty($book->image_path)
            ? (\Illuminate\Support\Str::startsWith($book->image_path, ['http://', 'https://'])
                ? $book->image_path
                : asset('storage/' . ltrim($book->image_path, '/')))
            : null;
    @endphp

    <!-- Header & Actions -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color: var(--dark-teal);">Edit Book</h4>
            <small class="text-muted">Update catalogue details, pricing, stock, and cover image</small>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('books.show', $book->id) }}"
                class="btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2"
                style="background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
                <i class="bi bi-eye"></i> View
            </a>
            <a href="{{ route('books.index') }}"
                class="btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2"
                style="background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
                <i class="bi bi-arrow-left"></i> Back to Books
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom"
            style="border-color: rgba(0, 114, 103, 0.1) !important;">
            <div>
                <h5 class="fw-bold mb-0" style="color: var(--dark-teal);">{{ $book->title }}</h5>
                <small class="text-muted">Modify the fields below and save your changes</small>
            </div>
            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
                Book #{{ $book->id }}
            </span>
        </div>

        <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3 g-lg-4">
                <!-- Title -->
                <div class="col-12 col-md-6">
                    <label for="title" class="form-label small fw-semibold text-dark">Title</label>
                    <input type="text" id="title" name="title"
                        value="{{ old('title', $book->title) }}"
                        class="form-control rounded-3 @error('title') is-invalid @enderror"
                        style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);"
                        required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Author -->
                <div class="col-12 col-md-6">
                    <label for="author" class="form-label small fw-semibold text-dark">Author</label>
                    <input type="text" id="author" name="author"
                        value="{{ old('author', $book->author) }}"
                        class="form-control rounded-3 @error('author') is-invalid @enderror"
                        style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);"
                        required>
                    @error('author')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Category -->
                <div class="col-12 col-md-4">
                    <label for="category_id" class="form-label small fw-semibold text-dark">Category</label>
                    <select id="category_id" name="category_id"
                        class="form-select rounded-3 @error('category_id') is-invalid @enderror"
                        style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ (string) old('category_id', $book->category_id) === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Quantity -->
                <div class="col-12 col-md-4">
                    <label for="quantity" class="form-label small fw-semibold text-dark">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="0"
                        value="{{ old('quantity', $book->quantity) }}"
                        class="form-control rounded-3 @error('quantity') is-invalid @enderror"
                        style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);"
                        required>
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Price -->
                <div class="col-12 col-md-4">
                    <label for="price" class="form-label small fw-semibold text-dark">Price</label>
                    <input type="number" id="price" name="price" step="any" min="0"
                        value="{{ old('price', $book->price) }}"
                        class="form-control rounded-3 @error('price') is-invalid @enderror"
                        style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);"
                        required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="col-12">
                    <label for="description" class="form-label small fw-semibold text-dark">Description</label>
                    <textarea id="description" name="description" rows="4"
                        class="form-control rounded-3 @error('description') is-invalid @enderror"
                        style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);">{{ old('description', $book->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Cover Image -->
                <div class="col-12">
                    <div class="p-3 rounded-4 d-flex flex-column flex-sm-row align-items-sm-center gap-3"
                        style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.12);">
                        @if ($currentImage)
                            <img src="{{ $currentImage }}" alt="{{ $book->title }}"
                                class="rounded-3 object-fit-cover flex-shrink-0 shadow-sm"
                                style="width: 72px; height: 92px;">
                        @else
                            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 72px; height: 92px; background-color: rgba(138, 213, 195, 0.3); color: var(--dark-teal);">
                                <i class="bi bi-image fs-3"></i>
                            </div>
                        @endif

                        <div class="flex-grow-1">
                            <label for="image" class="form-label small fw-semibold text-dark mb-1">Cover Image</label>
                            <input type="file" id="image" name="image" accept="image/*"
                                class="form-control rounded-3 @error('image') is-invalid @enderror @error('image_path') is-invalid @enderror"
                                style="background-color: #ffffff; border: 1px solid rgba(0, 114, 103, 0.15);">
                            <small class="text-muted d-block mt-1">
                                Leave empty to keep the current cover image.
                            </small>
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @error('image_path')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Bar -->
            <div class="d-flex flex-wrap justify-content-end gap-2 mt-4 pt-3 border-top"
                style="border-color: rgba(0, 114, 103, 0.1) !important;">
                <a href="{{ route('books.index') }}"
                    class="btn rounded-3 px-4 py-2 fw-semibold text-decoration-none"
                    style="background-color: var(--main-white); color: var(--dark-teal);">
                    Cancel
                </a>
                <button type="submit" class="btn btn-teal rounded-3 px-4 py-2 fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i> Update Book
                </button>
            </div>
        </form>
    </div>
@endsection
