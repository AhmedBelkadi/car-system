@extends('layouts.user.app')

@section('content')
    <div class="container pt-5 pb-3">
      

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="mb-0">{{ __('messages.all_reservations') }}</h5>
                    </div>
                    <div class="col-auto">
                        <span class="text-muted">{{ __('messages.total') }}: {{ $reservations->total() }}</span>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">{{ __('messages.id') }}</th>
                                <th>{{ __('messages.customer') }}</th>
                                <th>{{ __('messages.car') }}</th>
                                <th>{{ __('messages.start_date') }}</th>
                                <th>{{ __('messages.end_date') }}</th>
                                <th>{{ __('messages.status') }}</th>
                                <th class="text-end">{{ __('messages.total') }}</th>
                                <th class="text-end pe-3">{{ __('messages.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservations as $reservation)
                                <tr>
                                    <td class="ps-3">
                                        <span class="fw-medium">#{{ $reservation->id }}</span>
                                    </td>
                                    <td>   
                                        {{ $reservation->user->name }}
                                    </td>
                                    <td>
                                        <a href="{{ route('cars.show', $reservation->car) }}" class="text-decoration-none">
                                            {{ $reservation->car->name }}
                                        </a>
                                    </td>
                                    <td>
                                    {{ $reservation->start_date->format('M d, Y') }}
                                    </td>
                                    <td>
                                    {{ $reservation->end_date->format('M d, Y') }}
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'confirmed' => 'success',
                                                'cancelled' => 'danger',
                                                'completed' => 'success',

                                            ];
                                            $statusIcons = [
                                                'pending' => 'clock',
                                                'confirmed' => 'check-circle',
                                                'cancelled' => 'times-circle',
                                                'completed' => 'check-circle',
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$reservation->status] }}-subtle 
                                                    text-{{ $statusColors[$reservation->status] }} px-2 py-1">
                                            <i class="fas fa-{{ $statusIcons[$reservation->status] }} me-1"></i>
                                            {{ __('messages.' . $reservation->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-medium">${{ number_format($reservation->total_amount, 2) }}</span>
                                    </td>
                                    <td class="text-end ">
                                        <div class="btn-group">
                                        
                                            @if($reservation->status === 'pending')
                                            
                                                <form action="{{ route('user.reservations.cancel', $reservation) }}" 
                                                    method="POST" 
                                                    class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                            onclick="return confirm('Are you sure you want to cancel this reservation?')">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-2x mb-3"></i>
                                            <p class="mb-0">{{ __('messages.no_reservations_found') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($reservations->hasPages())
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            {{ __('messages.showing') }} {{ $reservations->firstItem() }} {{ __('messages.to') }} {{ $reservations->lastItem() }} 
                            {{ __('messages.of') }} {{ $reservations->total() }} {{ __('messages.reservations') }}
                        </div>
                        {{ $reservations->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>
@endsection 