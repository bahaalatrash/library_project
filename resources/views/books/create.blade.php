@extends('layouts.app')

@section('title', 'Add Book | Library Hub')
@section('project_name', 'Central Library')

@section('content')
    <!-- Header & Actions -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color: var(--dark-teal);">Add Book</h4>
            <small class="text-muted">Create a new catalogue entry with stock, pricing, and cover image</small>
        </div>

        <a href="{{ route('books.index') }}"
            class="btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2"
            style="background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
            <i class="bi bi-arrow-left"></i> Back to Books
        </a>
    </div>

    <!-- Form Card -->
    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom"
            style="border-color: rgba(0, 114, 103, 0.1) !important;">
            <div>
                <h5 class="fw-bold mb-0" style="color: var(--dark-teal);">New Book Details</h5>
                <small class="text-muted">Fill in the required information to add the book to the library</small>
            </div>
            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
                <i class="bi bi-book me-1"></i> Catalogue
            </span>
        </div>

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3 g-lg-4">
                <!-- Title -->
                <div class="col-12 col-md-6">
                    <label for="title" class="form-label small fw-semibold text-dark">Title</label>
                    <input type="text" id="title" name="title"
                        value="{{ old('title') }}"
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
                        value="{{ old('author') }}"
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
                        style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);"
                        required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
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
                        value="{{ old('quantity') }}"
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
                    <input type="number" id="price" name="price" step="0.01" min="0"
                        value="{{ old('price') }}"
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
                        style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Cover Image -->
                <div class="col-12">
                    <div class="p-3 rounded-4 d-flex flex-column flex-sm-row align-items-sm-center gap-3"
                        style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.12);">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 72px; height: 92px; background-color: rgba(138, 213, 195, 0.3); color: var(--dark-teal);">
                            <i class="bi bi-image fs-3"></i>
                        </div>

                        <div class="flex-grow-1">
                            <label for="image" class="form-label small fw-semibold text-dark mb-1">Cover Image</label>
                            <input type="file" id="image" name="image" accept="image/*"
                                class="form-control rounded-3 @error('image') is-invalid @enderror @error('image_path') is-invalid @enderror @error('imagepath') is-invalid @enderror"
                                style="background-color: #ffffff; border: 1px solid rgba(0, 114, 103, 0.15);">
                            <small class="text-muted d-block mt-1">
                                Optional. Upload a book cover image (JPG, PNG, WEBP).
                            </small>
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @error('image_path')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @error('imagepath')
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
                    <i class="bi bi-plus-circle me-1"></i> Add Book
                </button>
            </div>
        </form>
    </div>
@endsection
