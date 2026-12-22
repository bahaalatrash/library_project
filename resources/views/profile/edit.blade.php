@extends('layouts.app')

@section('title', 'My Profile | Library Hub')
@section('project_name', 'Central Library')

@section('content')
    @php
        $user = $user ?? auth()->user();
    @endphp

    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color: var(--dark-teal);">My Profile</h4>
            <small class="text-muted">Manage your personal information and account security</small>
        </div>
        <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}"
            class="btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2"
            style="background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <!-- Flash Status -->
    @if (session('status') === 'profile-updated')
        <div class="alert border-0 rounded-3 d-flex align-items-center gap-2 mb-4"
            style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
            <i class="bi bi-check-circle-fill"></i>
            <span class="fw-semibold">Profile information updated successfully.</span>
        </div>
    @elseif (session('status') === 'password-updated')
        <div class="alert border-0 rounded-3 d-flex align-items-center gap-2 mb-4"
            style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
            <i class="bi bi-check-circle-fill"></i>
            <span class="fw-semibold">Password updated successfully.</span>
        </div>
    @endif

    <!-- Profile Overview Card -->
    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-3 gap-lg-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm flex-shrink-0"
                style="width: 72px; height: 72px; background: var(--primary-gradient); font-size: 1.85rem;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="flex-grow-1">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h5 class="fw-bold mb-0 text-dark">{{ $user->name }}</h5>
                    @if (!empty($user->role))
                        <span class="badge rounded-pill px-3 py-1 text-capitalize"
                            style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal); font-size: 0.78rem;">
                            {{ $user->role }}
                        </span>
                    @endif
                </div>
                <div class="text-muted small d-flex flex-wrap gap-3 mt-1">
                    <span><i class="bi bi-envelope me-1" style="color: var(--dark-teal);"></i>{{ $user->email }}</span>
                    @if (!empty($user->phone))
                        <span><i class="bi bi-telephone me-1" style="color: var(--dark-teal);"></i>{{ $user->phone }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- 1. Update Profile Information -->
        <div class="col-12 col-lg-7">
            <div class="library-card p-3 p-lg-4 h-100">
                <div class="mb-3 pb-2 border-bottom" style="border-color: rgba(0, 114, 103, 0.1) !important;">
                    <h5 class="fw-bold mb-0" style="color: var(--dark-teal);">Profile Information</h5>
                    <small class="text-muted">Update your account's profile information and email address.</small>
                </div>

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                        @csrf
                    </form>
                @endif

                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold text-dark">Name</label>
                        <input id="name" name="name" type="text"
                            value="{{ old('name', $user->name) }}"
                            class="form-control rounded-3 @error('name') is-invalid @enderror"
                            style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);"
                            required autofocus autocomplete="name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-dark">Email</label>
                        <input id="email" name="email" type="email"
                            value="{{ old('email', $user->email) }}"
                            class="form-control rounded-3 @error('email') is-invalid @enderror"
                            style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);"
                            required autocomplete="username">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-2 small text-muted">
                                Your email address is unverified.
                                <button form="send-verification"
                                    class="btn btn-link p-0 align-baseline fw-semibold text-decoration-none"
                                    style="color: var(--dark-teal);">
                                    Click here to re-send the verification email.
                                </button>
                                @if (session('status') === 'verification-link-sent')
                                    <div class="text-success fw-semibold mt-1">
                                        A new verification link has been sent to your email address.
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-teal rounded-3 px-4 py-2 fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>

        <!-- 2. Update Password -->
        <div class="col-12 col-lg-5">
            <div class="library-card p-3 p-lg-4 h-100">
                <div class="mb-3 pb-2 border-bottom" style="border-color: rgba(0, 114, 103, 0.1) !important;">
                    <h5 class="fw-bold mb-0" style="color: var(--dark-teal);">Update Password</h5>
                    <small class="text-muted">Ensure your account is using a long, random password to stay secure.</small>
                </div>

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label for="update_password_current_password" class="form-label small fw-semibold text-dark">Current Password</label>
                        <input id="update_password_current_password" name="current_password" type="password"
                            class="form-control rounded-3 @error('current_password', 'updatePassword') is-invalid @enderror"
                            style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);"
                            autocomplete="current-password">
                        @error('current_password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="update_password_password" class="form-label small fw-semibold text-dark">New Password</label>
                        <input id="update_password_password" name="password" type="password"
                            class="form-control rounded-3 @error('password', 'updatePassword') is-invalid @enderror"
                            style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);"
                            autocomplete="new-password">
                        @error('password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="update_password_password_confirmation" class="form-label small fw-semibold text-dark">Confirm Password</label>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                            class="form-control rounded-3 @error('password_confirmation', 'updatePassword') is-invalid @enderror"
                            style="background-color: var(--main-white); border: 1px solid rgba(0, 114, 103, 0.15);"
                            autocomplete="new-password">
                        @error('password_confirmation', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn rounded-3 px-4 py-2 fw-semibold"
                        style="background-color: rgba(138, 213, 195, 0.45); color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.25);">
                        <i class="bi bi-shield-lock me-1"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
