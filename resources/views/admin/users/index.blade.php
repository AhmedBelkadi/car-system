@extends('layouts.app')

@section('content')
<!-- <div class="container"> -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ __('messages.users_management') }}</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>{{ __('messages.id') }}</th>
                            <th>{{ __('messages.name') }}</th>
                            <th>{{ __('messages.email') }}</th>
                            <th>{{ __('messages.role') }}</th>
                            <th>{{ __('messages.joined') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <form action="{{ route('admin.users.update-role', $user) }}" 
                                          method="POST" 
                                          class="d-flex align-items-center"
                                          id="role-form-{{ $user->id }}">
                                        @csrf
                                        @method('PUT')
                                        <select name="role_id" 
                                                class="custom-select custom-select-sm @error('role_id') is-invalid @enderror" 
                                                style="width: auto;"
                                                onchange="document.getElementById('role-form-{{ $user->id }}').submit()"
                                                {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                            @foreach(App\Models\Role::all() as $role)
                                                <option value="{{ $role->id }}" 
                                                        {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                                    {{ ucfirst($role->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <a href="{{ route('admin.users.show', $user) }}" 
                                       class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
<!-- </div> -->
@endsection 