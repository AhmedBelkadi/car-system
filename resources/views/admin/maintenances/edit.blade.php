@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ __('messages.edit_maintenance_record') }}</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.maintenances.update', $maintenance) }}" method="POST">
                @method('PUT')
                @include('admin.maintenances.form')
            </form>
        </div>
    </div>
</div>
@endsection 