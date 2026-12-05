@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-1">{{ __('messages.activity_log_details') }}</h1>
                    <p class="text-muted mb-0">{{ __('messages.detailed_information') }}</p>
                </div>
                <div>
                    <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>{{ __('messages.back_to_list') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Details Card -->
    <div class="card">
        <div class="card-body">
            <div class="row g-4">
                <!-- Basic Information -->
                <div class="col-md-6">
                    <h3 class="h5 mb-3">{{ __('messages.basic_information') }}</h3>
                    <dl class="row">
                        <dt class="col-sm-4">{{ __('messages.user') }}</dt>
                        <dd class="col-sm-8">{{ $log->user->name }}</dd>

                        <dt class="col-sm-4">{{ __('messages.action') }}</dt>
                        <dd class="col-sm-8">
                            <span class="badge text-white {{ 
                                $log->action === 'created' ? 'bg-success' : 
                                ($log->action === 'updated' ? 'bg-warning' : 
                                ($log->action === 'deleted' ? 'bg-danger' : 'bg-secondary')) 
                            }}">
                                {{ __('messages.' . $log->action) }}
                            </span>
                        </dd>

                        <dt class="col-sm-4">{{ __('messages.date_time') }}</dt>
                        <dd class="col-sm-8">{{ $log->created_at->format('M d, Y H:i:s') }}</dd>

                        <dt class="col-sm-4">{{ __('messages.description') }}</dt>
                        <dd class="col-sm-8">{{ $log->description }}</dd>
                    </dl>
                </div>

                <!-- Changes -->
                <div class="col-md-6">
                    <h3 class="h5 mb-3">{{ __('messages.changes') }}</h3>
                    @if($log->properties && count($log->properties) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('messages.field') }}</th>
                                        <th>{{ __('messages.old_value') }}</th>
                                        <th>{{ __('messages.new_value') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($log->properties as $field => $changes)
                                        <tr>
                                            <td>{{ ucfirst($field) }}</td>
                                            <td>
                                                @if(isset($changes['old']))
                                                    {{ is_array($changes['old']) ? json_encode($changes['old']) : $changes['old'] }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if(isset($changes['new']))
                                                    {{ is_array($changes['new']) ? json_encode($changes['new']) : $changes['new'] }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            {{ __('messages.no_changes_recorded') }}
                        </div>
                    @endif
                </div>

                <!-- Additional Information -->
                @if($log->subject_type)
                <div class="col-12">
                    <h3 class="h5 mb-3">{{ __('messages.additional_information') }}</h3>
                    <dl class="row">
                        <dt class="col-sm-2">{{ __('messages.model_type') }}</dt>
                        <dd class="col-sm-10">{{ class_basename($log->subject_type) }}</dd>

                        <dt class="col-sm-2">{{ __('messages.model_id') }}</dt>
                        <dd class="col-sm-10">{{ $log->subject_id }}</dd>

                        @if($log->causer_type)
                            <dt class="col-sm-2">{{ __('messages.causer_type') }}</dt>
                            <dd class="col-sm-10">{{ class_basename($log->causer_type) }}</dd>

                            <dt class="col-sm-2">{{ __('messages.causer_id') }}</dt>
                            <dd class="col-sm-10">{{ $log->causer_id }}</dd>
                        @endif
                    </dl>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection