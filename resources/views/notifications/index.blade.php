@extends('layouts.app')

@section('title', 'Notifications | Library Hub')
@section('project_name', 'Central Library')

@section('content')
    @php
        $isUnreadView = request()->routeIs('notifications.unread');
        $notificationsCollection = $notifications instanceof \Illuminate\Pagination\AbstractPaginator
            ? $notifications->getCollection()
            : collect($notifications);
        $unreadCount = $unreadCount ?? $notificationsCollection->whereNull('read_at')->count();
    @endphp

    <!-- Header & Actions -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0" style="color: var(--dark-teal);">Notifications</h4>
            <small class="text-muted">Borrow requests, payment updates, and system alerts</small>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="btn-group" role="group" aria-label="Notification filter">
                <a href="{{ route('notifications.index') }}"
                    class="btn btn-sm rounded-start-3 px-3 py-2 fw-semibold text-decoration-none"
                    style="{{ ! $isUnreadView ? 'background: var(--primary-gradient); color: #ffffff;' : 'background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);' }}">
                    All
                </a>
                <a href="{{ route('notifications.unread') }}"
                    class="btn btn-sm rounded-end-3 px-3 py-2 fw-semibold text-decoration-none d-inline-flex align-items-center gap-2"
                    style="{{ $isUnreadView ? 'background: var(--primary-gradient); color: #ffffff;' : 'background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);' }}">
                    <span>Unread</span>
                    <span class="badge rounded-pill"
                        style="{{ $isUnreadView ? 'background-color: #ffffff; color: var(--dark-teal);' : 'background-color: rgba(138, 213, 195, 0.45); color: var(--dark-teal);' }}">
                        {{ $unreadCount }}
                    </span>
                </a>
            </div>

            @if ($unreadCount > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="btn btn-sm rounded-3 px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2"
                        style="background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
                        <i class="bi bi-check2-all"></i> Mark all as read
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Flash Message -->
    @if (session('status'))
        <div class="alert border-0 rounded-3 d-flex align-items-center gap-2 mb-4"
            style="background-color: rgba(138, 213, 195, 0.35); color: var(--dark-teal);">
            <i class="bi bi-check-circle-fill"></i>
            <span class="fw-semibold">{{ session('status') }}</span>
        </div>
    @endif

    <!-- Notifications List Card -->
    <div class="library-card p-3 p-lg-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 pb-3 mb-3 border-bottom"
            style="border-color: rgba(0, 114, 103, 0.1) !important;">
            <div>
                <h5 class="fw-bold mb-0" style="color: var(--dark-teal);">
                    {{ $isUnreadView ? 'Unread Notifications' : 'All Notifications' }}
                </h5>
                <small class="text-muted">Click "Mark as read" on any item to update its status</small>
            </div>
            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                style="background-color: var(--main-white); color: var(--dark-teal);">
                Total: {{ $notifications instanceof \Illuminate\Pagination\AbstractPaginator ? $notifications->total() : $notificationsCollection->count() }}
            </span>
        </div>

        <div class="d-flex flex-column gap-3">
            @forelse ($notifications as $notification)
                @php
                    $isUnread = is_null($notification->read_at);
                    $data = is_array($notification->data) ? $notification->data : [];
                    $title = $data['title'] ?? ($data['subject'] ?? 'Notification');
                    $message = $data['message'] ?? ($data['body'] ?? 'You have a new update in Library Hub.');
                    $targetUrl = $data['url'] ?? null;
                @endphp

                <div class="p-3 p-lg-4 rounded-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3"
                    style="background-color: {{ $isUnread ? 'rgba(138, 213, 195, 0.16)' : 'var(--main-white)' }}; border: 1px solid {{ $isUnread ? 'rgba(0, 114, 103, 0.25)' : 'rgba(0, 114, 103, 0.08)' }};">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white shadow-sm"
                            style="width: 44px; height: 44px; background: {{ $isUnread ? 'var(--primary-gradient)' : '#94a3b8' }};">
                            <i class="bi {{ $isUnread ? 'bi-bell-fill' : 'bi-bell' }}"></i>
                        </div>

                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="fw-bold text-dark">{{ $title }}</span>
                                @if ($isUnread)
                                    <span class="badge rounded-pill px-2 py-1 fw-semibold"
                                        style="background-color: var(--dark-teal); color: #ffffff; font-size: 0.72rem;">
                                        Unread
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-2 py-1 fw-semibold"
                                        style="background-color: #ffffff; color: #64748b; font-size: 0.72rem;">
                                        Read
                                    </span>
                                @endif
                            </div>

                            <p class="text-muted mb-1 small" style="line-height: 1.55;">{{ $message }}</p>
                            <small class="text-muted d-inline-flex align-items-center gap-1">
                                <i class="bi bi-clock"></i>
                                {{ optional($notification->created_at)->diffForHumans() ?? $notification->created_at }}
                            </small>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        @if ($targetUrl)
                            <a href="{{ $targetUrl }}"
                                class="btn btn-sm rounded-3 px-3 py-2 fw-semibold text-decoration-none"
                                style="background-color: #ffffff; color: var(--dark-teal); border: 1px solid rgba(0, 114, 103, 0.2);">
                                Open
                            </a>
                        @endif

                        @if ($isUnread)
                            <form action="{{ route('notifications.read', ['notificationId' => $notification->id]) }}"
                                method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-teal rounded-3 px-3 py-2 fw-semibold">
                                    Mark as read
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-5">
                    <i class="bi bi-bell-slash fs-2 d-block mb-2 opacity-50"></i>
                    <div class="fw-semibold">
                        {{ $isUnreadView ? 'No unread notifications.' : 'No notifications found.' }}
                    </div>
                    <small>New activity from borrow requests and members will appear here.</small>
                </div>
            @endforelse
        </div>

        @if ($notifications instanceof \Illuminate\Pagination\AbstractPaginator && $notifications->hasPages())
            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
@endsection
