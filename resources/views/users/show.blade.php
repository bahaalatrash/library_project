@extends('layouts.app')

@section('title', 'User Details | Library Hub')
@section('project_name', 'Central Library')

@section('content')
    <!-- Header & Back Button -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color: var(--dark-teal);">User Details</h4>
            <small class="text-muted">Profile information and borrow requests history</small>
        </div>
        <a href="{{ route('users.index') }}"
            class="btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2"
            style="background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
            <i class="bi bi-arrow-left"></i> Back to Users
        </a>
    </div>

    <!-- User Profile Card -->
    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-3 gap-lg-4 pb-3 mb-3 border-bottom"
            style="border-color: rgba(0, 114, 103, 0.1) !important;">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm flex-shrink-0"
                style="width: 68px; height: 68px; background: var(--primary-gradient); font-size: 1.75rem;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="flex-grow-1">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h5 class="fw-bold mb-0 text-dark">{{ $user->name }}</h5>
                    <span class="badge rounded-pill px-3 py-1 text-capitalize"
                        style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal); font-size: 0.78rem;">
                        {{ $user->role }}
                    </span>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-4">
                <div class="p-3 rounded-3 h-100" style="background-color: var(--main-white);">
                    <div class="small text-muted mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-telephone" style="color: var(--dark-teal);"></i> Phone
                    </div>
                    <div class="fw-semibold text-dark">{{ $user->phone ?? '—' }}</div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="p-3 rounded-3 h-100" style="background-color: var(--main-white);">
                    <div class="small text-muted mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check" style="color: var(--dark-teal);"></i> Role
                    </div>
                    <div class="fw-semibold text-dark text-capitalize">{{ $user->role }}</div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="p-3 rounded-3 h-100" style="background-color: var(--main-white);">
                    <div class="small text-muted mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-geo-alt" style="color: var(--dark-teal);"></i> Address
                    </div>
                    <div class="fw-semibold text-dark">{{ $user->address ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Borrow Requests Table -->
    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div>
                <h5 class="fw-bold mb-0" style="color: var(--dark-teal);">Borrow Requests</h5>
                <small class="text-muted">All requests made by {{ $user->name }}</small>
            </div>
            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                style="background-color: var(--main-white); color: var(--dark-teal);">
                Total: {{ $user->borrowRequests->count() }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="small" style="background-color: var(--main-white); color: var(--dark-teal);">
                        <th class="border-0 rounded-start-3 py-3 px-3">#</th>
                        <th class="border-0 py-3 px-3">Status</th>
                        <th class="border-0 py-3 px-3">Total Price</th>
                        <th class="border-0 py-3 px-3">Order Date</th>
                        <th class="border-0 py-3 px-3">Payment Status</th>
                        <th class="border-0 rounded-end-3 py-3 px-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse ($user->borrowRequests as $request)
                        <tr>
                            <td class="px-3 text-muted fw-semibold">{{ $loop->iteration }}</td>
                            <td class="px-3">
                                <span class="badge rounded-pill px-3 py-1 text-capitalize"
                                    style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
                                    {{ $request->status }}
                                </span>
                            </td>
                            <td class="px-3 fw-semibold" style="color: #1e293b;">{{ $request->total_price }}</td>
                            <td class="px-3 text-muted">{{ $request->order_date }}</td>
                            <td class="px-3">
                                <span class="badge rounded-pill px-3 py-1 text-capitalize {{ $request->payment_status === 'paid' ? '' : 'bg-warning-subtle text-warning-emphasis' }}"
                                    style="{{ $request->payment_status === 'paid' ? 'background-color: rgba(0, 114, 103, 0.14); color: var(--dark-teal);' : '' }}">
                                    {{ $request->payment_status }}
                                </span>
                            </td>
                            <td class="px-3 text-end">
                                <a href="{{ route('borrow-requests.show', $request->id) }}"
                                    class="btn btn-sm rounded-3 px-2 py-1 fw-semibold text-decoration-none me-1"
                                    style="background-color: var(--main-white); color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
                                    View
                                </a>

                                {{-- update status --}}
                                @if ($request->status === 'preparing')
                                    <form
                                        action="{{ route('borrow-requests.updateStatus', ['borrowRequest' => $request->id, 'status' => 'sent']) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                            class="btn btn-sm btn-teal rounded-3 px-2 py-1 fw-semibold me-1"
                                            onclick="return confirm('Are you sure you want to sent this borrow request?')">Sent</button>
                                    </form>
                                @endif

                                {{-- update payment status --}}
                                @if ($request->payment_status === 'unpaid' && ($request->status === 'sent' || $request->status === 'preparing'))
                                    <form
                                        action="{{ route('borrow-requests.updatePaymentStatus', ['borrowRequest' => $request->id, 'paymentStatus' => 'paid']) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                            class="btn btn-sm rounded-3 px-2 py-1 fw-semibold"
                                            style="background-color: rgba(138, 213, 195, 0.45); color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.25);"
                                            onclick="return confirm('Are you sure you want to mark this borrow request as paid?')">
                                            Paid</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-4 d-block mb-1 opacity-50"></i>
                                No borrow requests found for this user.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
