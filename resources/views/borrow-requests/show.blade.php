@extends('layouts.app')

@section('title', 'Borrow Request Details | Library Hub')
@section('project_name', 'Central Library')

@section('content')
    <!-- Header & Back Button -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color: var(--dark-teal);">Borrow Request Details</h4>
            <small class="text-muted">Request overview, borrower info, and borrowed items</small>
        </div>
        <a href="{{ route('borrow-requests.index') }}"
            class="btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2"
            style="background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
            <i class="bi bi-arrow-left"></i> Back to Requests
        </a>
    </div>

    <!-- Request Summary Card -->
    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 pb-3 mb-3 border-bottom"
            style="border-color: rgba(0, 114, 103, 0.1) !important;">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm flex-shrink-0"
                    style="width: 56px; height: 56px; background: var(--primary-gradient); font-size: 1.35rem;">
                    {{ strtoupper(substr($borrowRequest->user->name, 0, 1)) }}
                </div>
                <div>
                    <h5 class="fw-bold mb-1 text-dark">{{ $borrowRequest->user->name }}</h5>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="badge rounded-pill px-3 py-1 text-capitalize"
                            style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
                            {{ $borrowRequest->status }}
                        </span>
                        <span
                            class="badge rounded-pill px-3 py-1 text-capitalize {{ $borrowRequest->payment_status === 'paid' ? '' : 'bg-warning-subtle text-warning-emphasis' }}"
                            style="{{ $borrowRequest->payment_status === 'paid' ? 'background-color: rgba(0, 114, 103, 0.14); color: var(--dark-teal);' : '' }}">
                            {{ $borrowRequest->payment_status }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Actions (Same Logic & Routes) -->
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if ($borrowRequest->status === 'preparing')
                    <form
                        action="{{ route('borrow-requests.updateStatus', ['borrowRequest' => $borrowRequest->id, 'status' => 'sent']) }}"
                        method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-sm btn-teal rounded-3 px-3 py-2 fw-semibold"
                            onclick="return confirm('Are you sure you want to sent this borrow request?')">Sent</button>
                    </form>
                @endif



                @if ($borrowRequest->status === 'pending')
                    <form
                        action="{{ route('borrow-requests.updateStatus', ['borrowRequest' => $borrowRequest->id, 'status' => 'preparing']) }}"
                        method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-sm btn-teal rounded-3 px-2 py-1 fw-semibold me-1"
                            onclick="return confirm('Are you sure you want to sent this borrow request?')">Accept</button>
                    </form>


                    <form
                        action="{{ route('borrow-requests.updateStatus', ['borrowRequest' => $borrowRequest->id, 'status' => 'rejected']) }}"
                        method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-sm btn-teal rounded-3 px-2 py-1 fw-semibold me-1"
                            onclick="return confirm('Are you sure you want to sent this borrow request?')">Reject</button>
                    </form>
                @endif


                @if (
                    $borrowRequest->payment_status === 'unpaid' &&
                        ($borrowRequest->status === 'sent' || $borrowRequest->status === 'preparing'))
                    <form
                        action="{{ route('borrow-requests.updatePaymentStatus', ['borrowRequest' => $borrowRequest->id, 'paymentStatus' => 'paid']) }}"
                        method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-sm rounded-3 px-3 py-2 fw-semibold"
                            style="background-color: rgba(138, 213, 195, 0.45); color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.25);"
                            onclick="return confirm('Are you sure you want to mark this borrow request as paid?')">
                            Paid</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: var(--main-white);">
                    <div class="small text-muted mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-cash-stack" style="color: var(--dark-teal);"></i> Total Price
                    </div>
                    <div class="fw-bold text-dark">{{ $borrowRequest->total_price }}</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: var(--main-white);">
                    <div class="small text-muted mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-calendar3" style="color: var(--dark-teal);"></i> Order Date
                    </div>
                    <div class="fw-semibold text-dark">{{ $borrowRequest->order_date }}</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: var(--main-white);">
                    <div class="small text-muted mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-credit-card" style="color: var(--dark-teal);"></i> Payment Method
                    </div>
                    <div class="fw-semibold text-dark text-capitalize">{{ $borrowRequest->payment_method }}</div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background-color: var(--main-white);">
                    <div class="small text-muted mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-geo-alt" style="color: var(--dark-teal);"></i> Address
                    </div>
                    <div class="fw-semibold text-dark">{{ $borrowRequest->address }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Collapsible Items (Books) Card -->
    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div>
                    <h5 class="fw-bold mb-0" style="color: var(--dark-teal);">Items</h5>
                    <small class="text-muted">Books included in this borrow request</small>
                </div>
                <span class="badge rounded-pill px-3 py-2 fw-semibold"
                    style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
                    {{ $borrowRequest->BorrowRequestsItems->count() }}
                    {{ \Illuminate\Support\Str::plural('Item', $borrowRequest->BorrowRequestsItems->count()) }}
                </span>
            </div>

            <button class="btn btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2" type="button"
                data-bs-toggle="collapse" data-bs-target="#requestItemsCollapse" aria-expanded="false"
                aria-controls="requestItemsCollapse"
                style="background-color: var(--main-white); color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
                <span>Show Items</span>
                <i class="bi bi-chevron-down"></i>
            </button>
        </div>

        <div class="collapse mt-3" id="requestItemsCollapse">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="small" style="background-color: var(--main-white); color: var(--dark-teal);">
                            <th class="border-0 rounded-start-3 py-3 px-3">#</th>
                            <th class="border-0 py-3 px-3">Book</th>
                            <th class="border-0 py-3 px-3">Return Date</th>

                            <th class="border-0 py-3 px-3">Quantity</th>
                            <th class="border-0 rounded-end-3 py-3 px-3 text-end">Price</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 0.9rem;">
                        @forelse ($borrowRequest->BorrowRequestsItems as $item)
                            <tr>
                                <td class="px-3 text-muted fw-semibold">{{ $loop->iteration }}</td>
                                <td class="px-3 fw-semibold text-dark">
                                    {{ $item->book->title ?? ($item->title ?? '—') }}
                                </td>
                                <td class="px-3 fw-semibold text-dark">
                                    {{ $item->return_date ?? ($item->return_date ?? '—') }}
                                </td>
                                <td class="px-3 text-muted">{{ $item->quantity ?? 1 }}</td>
                                <td class="px-3 text-end fw-semibold" style="color: #1e293b;">
                                    {{ $item->price ?? ($item->book->price ?? '—') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-book fs-4 d-block mb-1 opacity-50"></i>
                                    No items found in this request.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
