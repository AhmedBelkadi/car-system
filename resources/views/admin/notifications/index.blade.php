@extends('layouts.app')

@section('content')

    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-2">{{ __('messages.notifications') }}</h1>
                    <p class="text-muted small">{{ __('messages.stay_updated') }}</p>
                </div>
                @if($notifications->where('read_at', null)->count() > 0)
                    <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check-double me-2"></i>
                            {{ __('messages.mark_all_read') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="card">
        <div class="list-group list-group-flush">
            @forelse($notifications as $notification)
                <div class="list-group-item {{ $notification->read_at ? '' : 'bg-light' }}">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            @switch($notification->data['type'] ?? '')
                                @case('reservation')
                                    <i class="fas fa-calendar text-primary fs-5"></i>
                                    @break
                                @case('maintenance')
                                    <i class="fas fa-tools text-warning fs-5"></i>
                                    @break
                                @case('low_availability')
                                    <i class="fas fa-exclamation-triangle text-danger fs-5"></i>
                                    @break
                                @default
                                    <i class="fas fa-bell text-secondary fs-5"></i>
                            @endswitch
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <h6 class="mb-1">{{ $notification->data['title'] ?? __('messages.notification') }}</h6>
                            <p class="mb-1 text-muted">{{ $notification->data['message'] ?? '' }}</p>
                            <div class="small">
                                <span class="text-muted">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                                @if(!$notification->read_at)
                                    <form action="{{ route('admin.notifications.mark-read', $notification->id) }}" method="POST" class="d-inline ms-2">
                                        @csrf
                                        <button type="submit" class="btn btn-link btn-sm p-0 text-primary">
                                            {{ __('messages.mark_as_read') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        @if($notification->data['action_url'] ?? false)
                            <div class="ms-3">
                                <a href="{{ $notification->data['action_url'] }}" 
                                    class="btn btn-outline-primary btn-sm">
                                    {{ __('messages.view') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="list-group-item text-center py-5">
                    <i class="fas fa-bell-slash fs-1 text-muted mb-3"></i>
                    <p class="text-muted mb-0">{{ __('messages.no_notifications') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Pagination -->
    @if($notifications->hasPages())
        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    @endif

@endsection 