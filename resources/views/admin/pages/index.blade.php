@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ __('messages.pages_management') }}</h1>
    </div>



    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">{{ __('messages.page_content') }}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>{{ __('messages.title') }}</th>
                            <th>{{ __('messages.slug') }}</th>
                            <th>{{ __('messages.last_updated') }}</th>
                            <th>{{ __('messages.status') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pages as $page)
                            <tr>
                                <td>{{ $page->title }}</td>
                                <td>{{ $page->slug }}</td>
                                <td>{{ $page->updated_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <span class="badge badge-{{ $page->is_active ? 'success' : 'danger' }}">
                                        {{ $page->is_active ? __('messages.active') : __('messages.inactive') }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.pages.edit', $page->id) }}" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i> {{ __('messages.edit') }}
                                    </a>
                                    <a href="{{ url($page->slug) }}" 
                                       class="btn btn-info btn-sm" 
                                       target="_blank">
                                        <i class="fas fa-eye"></i> {{ __('messages.view') }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection 