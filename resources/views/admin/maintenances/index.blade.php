@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ __('messages.maintenance_records') }}</h1>
        <a href="{{ route('admin.maintenances.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> {{ __('messages.add_new_maintenance_record') }}
        </a>
    </div>



    <!-- Maintenance Records Table -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="maintenanceTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>{{ __('messages.car') }}</th>
                            <th>{{ __('messages.maintenance_start_date') }}</th>
                            <th>{{ __('messages.maintenance_end_date') }}</th>
                            <th>{{ __('messages.maintenance_cost') }}</th>
                            <th>{{ __('messages.maintenance_details') }}</th>
                            <th>{{ __('messages.status') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($maintenances as $maintenance)
                            <tr>
                                <td>{{ $maintenance->car->name }}</td>
                                <td>{{ $maintenance->start_date->format('M d, Y') }}</td>
                                <td>{{ $maintenance->end_date->format('M d, Y') }}</td>
                                <td>${{ number_format($maintenance->cost, 2) }}</td>
                                <td>{{ Str::limit($maintenance->description, 50) }}</td>
                                <td>
                                    @switch($maintenance->status)
                                        @case('pending')
                                            <span class="badge badge-warning text-white">{{ __('messages.pending') }}</span>
                                            @break
                                        @case('in-progress')
                                            <span class="badge badge-info text-white">{{ __('messages.inProgress') }}</span>
                                            @break
                                        @case('completed')
                                            <span class="badge badge-success text-white">{{ __('messages.completed') }}</span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge badge-danger text-white">{{ __('messages.cancelled') }}</span>
                                            @break
                                        @default
                                            <span class="badge badge-secondary text-white">{{ __('messages.' . $maintenance->status) }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    <a href="{{ route('admin.maintenances.edit', $maintenance) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.maintenances.destroy', $maintenance) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('{{ __('messages.delete_maintenance_confirm') }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">{{ __('messages.no_maintenance_records') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="mt-3">
                {{ $maintenances->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge {
        font-size: 0.9em;
        padding: 0.5em 1em;
    }
</style>
@endpush 