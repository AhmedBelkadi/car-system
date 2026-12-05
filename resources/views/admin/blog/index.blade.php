@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ __('messages.blog_posts') }}</h1>
        <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> {{ __('messages.new_post') }}
        </a>
    </div>

  

    <!-- Posts Table -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="postsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>{{ __('messages.title') }}</th>
                            <th>{{ __('messages.status') }}</th>
                            <th>{{ __('messages.published_date') }}</th>
                            <th>{{ __('messages.created_at') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($post->image)
                                            <img src="{{ Storage::url($post->image) }}" 
                                                 alt="{{ $post->title }}" 
                                                 class="img-thumbnail me-2" 
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <div class="font-weight-bold">{{ $post->title }}</div>
                                            <div class="small text-muted">{{ Str::limit($post->excerpt, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($post->is_published)
                                        <span class="badge bg-success">{{ __('messages.published') }}</span>
                                    @else
                                        <span class="badge bg-warning">{{ __('messages.draft') }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $post->published_at ? $post->published_at->format('M d, Y H:i') : __('messages.not_published') }}
                                </td>
                                <td>{{ $post->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('blog.show', $post->slug) }}" 
                                           class="btn btn-sm btn-info"
                                           target="_blank">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.blog.edit', $post) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                onclick="confirmDelete('{{ $post->id }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>

                                    <form id="delete-form-{{ $post->id }}" 
                                          action="{{ route('admin.blog.destroy', $post) }}" 
                                          method="POST" 
                                          class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>{{ __('messages.no_posts_found') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</div>


@endsection 


@section('scripts')
<script>
function confirmDelete(postId) {
    if (confirm('{{ __('messages.confirm_delete_post') }}')) {
        document.getElementById('delete-form-' + postId).submit();
    }
}
</script>
@endsection 