@extends('layouts.app')

@section('title', ($book->title ?? 'Book Details') . ' | Library Hub')
@section('project_name', 'Central Library')

@section('content')
    @php
        $categoryName = is_object($book->category ?? null)
            ? ($book->category->name ?? '—')
            : ($book->category ?? '—');
        $totalQty = (int) ($book->quantity ?? 0);
        $availableQty = (int) ($book->available_quantity ?? 0);
        $isAvailable = $availableQty > 0;
    @endphp

    <!-- Header & Back Button -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color: var(--dark-teal);">Book Details</h4>
            <small class="text-muted">Catalogue overview, stock availability, and description</small>
        </div>
        <a href="{{ Route::has('books.index') ? route('books.index') : url('/books') }}"
            class="btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2"
            style="background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
            <i class="bi bi-arrow-left"></i> Back to Books
        </a>
    </div>

    <!-- Main Book Card -->
    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 pb-3 mb-4 border-bottom"
            style="border-color: rgba(0, 114, 103, 0.1) !important;">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center text-white fw-bold shadow-sm flex-shrink-0"
                    style="width: 60px; height: 60px; background: var(--primary-gradient); font-size: 1.5rem;">
                    <i class="bi bi-book-half"></i>
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="badge rounded-pill px-3 py-1 fw-semibold"
                            style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
                            {{ $categoryName }}
                        </span>
                        <span class="badge rounded-pill px-3 py-1 fw-semibold {{ $isAvailable ? '' : 'bg-warning-subtle text-warning-emphasis' }}"
                            style="{{ $isAvailable ? 'background-color: rgba(0, 114, 103, 0.14); color: var(--dark-teal);' : '' }}">
                            {{ $isAvailable ? 'Available' : 'Out of Stock' }}
                        </span>
                    </div>
                    <h4 class="fw-bold mb-1 text-dark">{{ $book->title }}</h4>
                    <div class="text-muted small d-flex align-items-center gap-2">
                        <i class="bi bi-person" style="color: var(--dark-teal);"></i>
                        <span>{{ $book->author ?? '—' }}</span>
                    </div>
                </div>
            </div>

            @if (Route::has('books.edit'))
                <a href="{{ route('books.edit', $book->id) }}"
                    class="btn btn-sm btn-teal rounded-3 px-3 py-2 fw-semibold text-decoration-none">
                    <i class="bi bi-pencil-square me-1"></i> Edit Book
                </a>
            @endif
        </div>

        <!-- Metrics Grid -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: var(--main-white);">
                    <div class="small text-muted mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-tag" style="color: var(--dark-teal);"></i> Price
                    </div>
                    <div class="fw-bold text-dark fs-5">{{ $book->price }}</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: var(--main-white);">
                    <div class="small text-muted mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-stack" style="color: var(--dark-teal);"></i> Total Quantity
                    </div>
                    <div class="fw-bold text-dark fs-5">{{ $totalQty }}</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: var(--main-white);">
                    <div class="small text-muted mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-check2-circle" style="color: var(--dark-teal);"></i> Available Quantity
                    </div>
                    <div class="fw-bold fs-5" style="color: var(--dark-teal);">{{ $availableQty }}</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: var(--main-white);">
                    <div class="small text-muted mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-journal-bookmark" style="color: var(--dark-teal);"></i> Category
                    </div>
                    <div class="fw-semibold text-dark">{{ $categoryName }}</div>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="p-3 p-lg-4 rounded-4" style="background-color: var(--main-white);">
            <h6 class="fw-bold mb-2" style="color: var(--dark-teal);">
                <i class="bi bi-text-paragraph me-1"></i> Description
            </h6>
            <p class="text-muted mb-0" style="line-height: 1.75;">
                {{ $book->description ?: 'No description available for this book.' }}
            </p>
        </div>
    </div>
@endsection
