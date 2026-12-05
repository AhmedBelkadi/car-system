@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2 mb-1">{{ __('messages.activity_logs') }}</h1>
            <p class="text-muted">{{ __('messages.track_actions') }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.activity-logs.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <label for="user_id" class="form-label">{{ __('messages.user') }}</label>
                        <select name="user_id" id="user_id" class="custom-select">
                            <option value="">{{ __('messages.all_users') }}</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="action" class="form-label">{{ __('messages.action') }}</label>
                        <select name="action" id="action" class="custom-select">
                            <option value="">{{ __('messages.all_actions') }}</option>
                            <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>{{ __('messages.created') }}</option>
                            <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>{{ __('messages.updated') }}</option>
                            <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>{{ __('messages.deleted') }}</option>
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="start_date" class="form-label">{{ __('messages.start_date') }}</label>
                        <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="form-control">
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="end_date" class="form-label">{{ __('messages.end_date') }}</label>
                        <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="form-control">
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2"></i>{{ __('messages.apply_filters') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Activity Log Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('messages.user') }}</th>
                            <th>{{ __('messages.action') }}</th>
                            <th>{{ __('messages.description') }}</th>
                            <th>{{ __('messages.date') }}</th>
                            <th class="text-end">{{ __('messages.details') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="align-middle">
                                    {{ $log->user->name }}
                                </td>
                                <td class="align-middle">
                                    <span class="badge text-white {{ 
                                        $log->action === 'created' ? 'bg-success' : 
                                        ($log->action === 'updated' ? 'bg-warning' : 
                                        ($log->action === 'deleted' ? 'bg-danger' : 'bg-secondary')) 
                                    }}">
                                        {{ __('messages.' . $log->action) }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    {{ $log->description }}
                                </td>
                                <td class="align-middle">
                                    {{ $log->created_at->format('M d, Y H:i') }}
                                </td>
                                <td class="align-middle text-end">
                                    <a href="{{ route('admin.activity-logs.show', $log) }}" class="btn btn-sm btn-outline-primary">
                                        {{ __('messages.view_details') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    {{ __('messages.no_logs_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($logs->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-center">
                    {{ $logs->withQueryString()->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection 