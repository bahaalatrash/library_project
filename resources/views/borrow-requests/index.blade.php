<table>
    <th>
        <tr>
            <td>User Name</td>
            <td>Status</td>
            <td>Total Price</td>
            <td>Order Date</td>
            <td>Payment Status</td>
            <td>Actions</td>

        </tr>
    </th>
    <tbody>
        @foreach ($borrowRequests as $request)
            <tr>
                <td>{{ $request->user->name }}</td>
                <td>{{ $request->status }}</td>
                <td>{{ $request->total_price }}</td>
                <td>{{ $request->order_date }}</td>
                <td>{{ $request->payment_status }}</td>
                <td>
                    <a href="{{ route('borrow-requests.show', $request->id) }}">View</a>
                    {{-- update status --}}
                    @if ($request->status === 'preparing')
                        <form
                            action="{{ route('borrow-requests.updateStatus', ['borrowRequest' => $request->id, 'status' => 'sent']) }}"
                            method="POST" style="display: inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-link"
                                onclick="return confirm('Are you sure you want to sent this borrow request?')">Sent</button>
                        </form>
                    @endif

                    {{-- update payment status --}}
                    @if ($request->payment_status === 'unpaid' && ($request->status === 'sent' || $request->status === 'preparing'))
                        <form
                            action="{{ route('borrow-requests.updatePaymentStatus', ['borrowRequest' => $request->id, 'paymentStatus' => 'paid']) }}"
                            method="POST" style="display: inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-link"
                                onclick="return confirm('Are you sure you want to mark this borrow request as paid?')">
                                Paid</button>
                        </form>
                    @endif





                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $borrowRequests->links() }}
<div class="bk-toolbar">
    <!-- Status filter -->
    <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            <i class="bi bi-funnel"></i> Filter By Status
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            @foreach ($statuses as $status)
                <li>
                    <a class="dropdown-item is-capitalized {{ request()->url() === route('borrow-requests.filter', $status->value) ? 'active' : '' }}"
                        href="{{ route('borrow-requests.filter', $status->value) }}">
                        {{ $status->value }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- Undo Filtering -->
    <a href="{{ route('borrow-requests.index') }}" class="btn btn-link-muted">
        <i class="bi bi-x-circle"></i> Undo Filtering
    </a>
</div>
</div>
