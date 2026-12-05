@extends('layouts.user.app')

@section('content')
<!-- <div class="container-fluid py-5"> -->
    <div class="container pt-5 pb-3">
            
  


            <div class="card">
                <div class="card-body">
                <h1>{{ __('messages.my_rentals') }}</h1>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.id') }}</th>
                                    <th>{{ __('messages.customer') }}</th>
                                    <th>{{ __('messages.car') }}</th>
                                    <th>{{ __('messages.start_date') }}</th>
                                    <th>{{ __('messages.end_date') }}</th>
                                    <th>{{ __('messages.status') }}</th>
                                    <th>{{ __('messages.total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rentals as $rental)
                                    <tr>
                                        <td>{{ $rental->id }}</td>
                                        <td>
                                            <a href="{{ route('admin.users.show', $rental->user) }}">
                                                {{ $rental->user->name }}
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.cars.show', $rental->car) }}">
                                                {{ $rental->car->name }}
                                            </a>
                                        </td>
                                        <td>{{ $rental->start_date->format('Y-m-d') }}</td>
                                        <td>{{ $rental->end_date->format('Y-m-d') }}</td>
                                        <td>
                                            <span class="badge text-white bg-{{ $rental->status === 'active' ? 'success' : ($rental->status === 'completed' ? 'info' : 'danger') }}">
                                                {{ ucfirst($rental->status) }}
                                            </span>
                                        </td>
                                        <td>${{ number_format($rental->total_amount, 2) }}</td>
                                
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">{{ __('messages.no_rentals_found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $rentals->links() }}
                    </div>
                </div>
            </div>
    
    </div>
<!-- </div>  -->

@endsection 