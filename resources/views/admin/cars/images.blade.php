@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Manage Car Images</h3>
                </div>
                <div class="card-body">
                    <!-- Upload Form -->
                    <form action="{{ route('admin.cars.images.store', $car->slug) }}" method="POST" enctype="multipart/form-data" class="mb-4">
                        @csrf
                        <div class="form-group">
                            <label for="images">Upload Images</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="images" name="images[]" multiple accept="image/*" required>
                                <label class="custom-file-label" for="images">Choose files</label>
                            </div>
                            <small class="form-text text-muted">You can select multiple images. Maximum size per image: 2MB</small>
                        </div>
                        <div id="image-preview" class="row mt-3"></div>
                        <button type="submit" class="btn btn-primary">Upload Images</button>
                    </form>

                    <!-- Existing Images -->
                    <h4 class="mt-4">Current Images</h4>
                    <div class="row">
                        @foreach($car->images as $image)
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                <img src="{{ asset('storage/' . $image->path) }}" class="card-img-top" alt="Car Image">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            @if($image->is_primary)
                                            <span class="badge badge-success">Primary Image</span>
                                            @else
                                            <form action="{{ route('admin.cars.images.set-primary', $image->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Set as Primary</button>
                                            </form>
                                            @endif
                                        </div>
                                        <form action="{{ route('admin.cars.images.delete', $image->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this image?')">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('images').addEventListener('change', function(e) {
    const preview = document.getElementById('image-preview');
    preview.innerHTML = '';

    Array.from(e.target.files).forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(event) {
            const col = document.createElement('div');
            col.className = 'col-md-4 mb-3';
            col.innerHTML = `
                <div class="card">
                    <img src="${event.target.result}" class="card-img-top" alt="Preview">
                    <div class="card-body">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="primary_${index}" name="is_primary[${index}]" value="1">
                            <label class="custom-control-label" for="primary_${index}">Set as primary image</label>
                        </div>
                    </div>
                </div>
            `;
            preview.appendChild(col);
        }
        reader.readAsDataURL(file);
    });
});
</script>
@endsection 