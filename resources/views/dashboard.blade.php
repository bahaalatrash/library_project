@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card library-card p-4">
                <h1 class="mb-3">Welcome to Library Hub Management System</h1>
                <p class="mb-0">This is your dashboard where you can manage books, borrowers, requests, and system settings. Use the sidebar to navigate through different sections of the application.</p>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card library-card p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-journal-bookmark-fill fs-2 text-primary"></i>
                    <div>
                        <h5 class="mb-1">Books</h5>
                        <p class="mb-0 text-muted">Manage your book catalogue and stock.</p>
                    </div>
                </div>




@endsection
