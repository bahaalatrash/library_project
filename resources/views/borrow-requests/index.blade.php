@extends('layouts.app')

@section('title', 'Borrow Requests | Library Hub')
@section('project_name', 'Central Library')

@section('content')
    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div>
                <h5 class="fw-bold mb-0" style="color: var(--dark-teal);">Borrow Requests</h5>
                <small class="text-muted">Manage orders, status, and payment state</small>
            </div>

            <div class="bk-toolbar d-flex flex-wrap align-items-center gap-2">
                <!-- Status filter -->
                <div class="dropdown">
                    <button class="btn btn-sm rounded-3 px-3 py-2 fw-semibold dropdown-toggle" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false"
                        style="background-color: var(--main-white); color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
                        <i class="bi bi-funnel me-1"></i> Filter By Status
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="border-radius: 12px;">
                        @foreach ($statuses as $status)
                            <li>
                                <a class="dropdown-item text-capitalize small {{ request()->url() === route('borrow-requests.filter', $status->value) ? 'active' : '' }}"
                                    style="{{ request()->url() === route('borrow-requests.filter', $status->value) ? 'background: var(--primary-gradient); color: #fff;' : '' }}"
                                    href="{{ route('borrow-requests.filter', $status->value) }}">
                                    {{ $status->value }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Undo Filtering -->
                <a href="{{ route('borrow-requests.index') }}"
                    class="btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none"
                    style="color: #64748b; background-color: var(--main-white);">
                    <i class="bi bi-x-circle me-1"></i> Undo Filtering
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="small" style="background-color: var(--main-white); color: var(--dark-teal);">
                        <th class="border-0 rounded-start-3 py-3 px-3">User Name</th>
                        <th class="border-0 py-3 px-3">Status</th>
                        <th class="border-0 py-3 px-3">Total Price</th>
                        <th class="border-0 py-3 px-3">Order Date</th>
                        <th class="border-0 py-3 px-3">Payment Status</th>
                        <th class="border-0 rounded-end-3 py-3 px-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @foreach ($borrowRequests as $request)
                        <tr>
                            <td class="px-3 fw-semibold text-dark">{{ $request->user->name }}</td>
                            <td class="px-3">
                                <span class="badge rounded-pill px-3 py-1 text-capitalize"
                                    style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
                                    {{ $request->status }}
                                </span>
                            </td>
                            <td class="px-3 fw-semibold" style="color: #1e293b;">{{ $request->total_price }}</td>
                            <td class="px-3 text-muted">{{ $request->order_date }}</td>
                            <td class="px-3">
                                <span
                                    class="badge rounded-pill px-3 py-1 text-capitalize {{ $request->payment_status === 'paid' ? '' : 'bg-warning-subtle text-warning-emphasis' }}"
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


                                @if ($request->status === 'pending')
                                    <form
                                        action="{{ route('borrow-requests.updateStatus', ['borrowRequest' => $request->id, 'status' => 'preparing']) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                            class="btn btn-sm btn-teal rounded-3 px-2 py-1 fw-semibold me-1"
                                            onclick="return confirm('Are you sure you want to sent this borrow request?')">Accept</button>
                                    </form>


                                    <form
                                        action="{{ route('borrow-requests.updateStatus', ['borrowRequest' => $request->id, 'status' => 'rejected']) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                            class="btn btn-sm btn-teal rounded-3 px-2 py-1 fw-semibold me-1"
                                            onclick="return confirm('Are you sure you want to sent this borrow request?')">Reject</button>
                                    </form>
                                @endif


                                {{-- update payment status --}}
                                @if ($request->payment_status === 'unpaid' && ($request->status === 'sent' || $request->status === 'preparing'))
                                    <form
                                        action="{{ route('borrow-requests.updatePaymentStatus', ['borrowRequest' => $request->id, 'paymentStatus' => 'paid']) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm rounded-3 px-2 py-1 fw-semibold"
                                            style="background-color: rgba(138, 213, 195, 0.45); color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.25);"
                                            onclick="return confirm('Are you sure you want to mark this borrow request as paid?')">
                                            Paid</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $borrowRequests->links() }}
        </div>
    </div>
@endsection
