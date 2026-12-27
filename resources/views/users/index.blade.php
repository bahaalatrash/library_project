@extends('layouts.app')

@section('title', 'Users | Library Hub')
@section('project_name', 'Central Library')

@section('content')
    @php
        $visibleUsersCount =
            $users instanceof \Illuminate\Pagination\AbstractPaginator
                ? $users->getCollection()->where('role', '!=', 'admin')->count()
                : collect($users)->where('role', '!=', 'admin')->count();
    @endphp

    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div>
                <h5 class="fw-bold mb-0" style="color: var(--dark-teal);">Users</h5>
                <small class="text-muted">Library members and system accounts</small>
            </div>
            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                style="background-color: var(--main-white); color: var(--dark-teal);">
                Total:
                {{ $users instanceof \Illuminate\Pagination\AbstractPaginator ? $users->total() : $visibleUsersCount }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="small" style="background-color: var(--main-white); color: var(--dark-teal);">
                        <th class="border-0 rounded-start-3 py-3 px-3">Name</th>
                        <th class="border-0 py-3 px-3">Phone</th>
                        <th class="border-0 py-3 px-3">Address</th>
                        <th class="border-0 rounded-end-3 py-3 px-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @foreach ($users as $user)
                        @if ($user->role === 'admin')
                            @continue
                        @else
                            <tr>
                                <td class="px-3 fw-semibold text-dark">{{ $user->name }}</td>
                                <td class="px-3 text-muted">
                                    <span class="badge rounded-pill px-3 py-1 text-capitalize"
                                        style="background-color: rgba(148, 220, 203, 0.35); color: var(--dark-teal);">
                                        {{ $user->phone }}
                                    </span>
                                </td>

                                <td class="px-3 text-muted">{{ $user->address }}</td>
                                <td class="px-3 text-end">
                                    <a href="{{ route('users.show', $user->id) }}"
                                        class="btn btn-sm rounded-3 px-3 py-1 fw-semibold text-decoration-none"
                                        style="background-color: var(--main-white); color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
@endsection
