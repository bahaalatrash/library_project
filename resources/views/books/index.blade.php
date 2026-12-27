@extends('layouts.app')

@section('title', 'Books | Library Hub')
@section('project_name', 'Central Library')

@section('content')
    <!-- Header & Add Button -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color: var(--dark-teal);">Books</h4>
            <small class="text-muted">Manage catalogue titles, stock availability, and pricing</small>
        </div>

        <a href="{{ route('books.create') }}"
            class="btn btn-sm btn-teal rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i> Add Book
        </a>
    </div>

    <!-- Flash Message -->
    @if (session('status'))
        <div class="alert border-0 rounded-3 d-flex align-items-center gap-2 mb-4"
            style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
            <i class="bi bi-check-circle-fill"></i>
            <span class="fw-semibold">{{ session('status') }}</span>
        </div>
    @endif

    <!-- Books Table Card -->
    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom"
            style="border-color: rgba(0, 114, 103, 0.1) !important;">
            <div>
                <h5 class="fw-bold mb-0" style="color: var(--dark-teal);">Catalogue</h5>
                <small class="text-muted">All books registered in the library</small>
            </div>
            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
                {{ $books instanceof \Illuminate\Pagination\AbstractPaginator ? $books->total() : $books->count() }}
                {{ \Illuminate\Support\Str::plural('Book', $books instanceof \Illuminate\Pagination\AbstractPaginator ? $books->total() : $books->count()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="small" style="background-color: var(--main-white); color: var(--dark-teal);">
                        <th class="border-0 rounded-start-3 py-3 px-3">#</th>
                        <th class="border-0 py-3 px-3">Title</th>
                        <th class="border-0 py-3 px-3">Author</th>
                        <th class="border-0 py-3 px-3">Description</th>
                        <th class="border-0 py-3 px-3">Category</th>
                        <th class="border-0 py-3 px-3 text-center">Available</th>
                        <th class="border-0 py-3 px-3 text-end">Price</th>
                        <th class="border-0 rounded-end-3 py-3 px-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse ($books as $book)
                        @php
                            $availableQty = (int) ($book->available_quantity ?? 0);
                            $categoryName = $book->category->name ?? '—';
                        @endphp
                        <tr>
                            <td class="px-3 text-muted fw-semibold">
                                {{ $books instanceof \Illuminate\Pagination\AbstractPaginator ? $books->firstItem() + $loop->index : $loop->iteration }}
                            </td>
                            <td class="px-3 fw-semibold text-dark">{{ $book->title }}</td>
                            <td class="px-3 text-muted">{{ $book->author ?? '—' }}</td>
                            <td class="px-3 text-muted" style="max-width: 260px;">
                                {{ \Illuminate\Support\Str::limit($book->description ?? '—', 70) }}
                            </td>
                            <td class="px-3">
                                <span class="badge rounded-pill px-3 py-1 fw-semibold"
                                    style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
                                    {{ $categoryName }}
                                </span>
                            </td>
                            <td class="px-3 text-center">
                                <span class="badge rounded-pill px-3 py-1 fw-semibold {{ $availableQty > 0 ? '' : 'bg-warning-subtle text-warning-emphasis' }}"
                                    style="{{ $availableQty > 0 ? 'background-color: rgba(0, 114, 103, 0.14); color: var(--dark-teal);' : '' }}">
                                    {{ $availableQty }}
                                </span>
                            </td>
                            <td class="px-3 text-end fw-semibold" style="color: #1e293b;">
                                {{ $book->price }}
                            </td>
                            <td class="px-3 text-end">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('books.show', $book->id) }}"
                                        class="btn btn-sm rounded-3 px-2 py-1 text-decoration-none"
                                        style="background-color: var(--main-white); color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.18);"
                                        title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('books.edit', $book->id) }}"
                                        class="btn btn-sm rounded-3 px-2 py-1 text-decoration-none"
                                        style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.22);"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1"
                                            title="Delete"
                                            onclick="return confirm('Are you sure you want to delete this book?')">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-book fs-2 d-block mb-2 opacity-50"></i>
                                <div class="fw-semibold">No books found.</div>
                                <small>Click "Add Book" to insert the first book into the catalogue.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($books instanceof \Illuminate\Pagination\AbstractPaginator && $books->hasPages())
            <div class="mt-4">
                {{ $books->links() }}
            </div>
        @endif
    </div>
@endsection
