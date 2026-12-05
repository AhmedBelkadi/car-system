<div class="card">
    <div class="card-header">
        <h5 class="mb-0">{{ __('messages.car_images_title') }}</h5>
    </div>
    <div class="card-body">
        <!-- Current Images -->
        <div class="row mb-4">
            @forelse($car->images as $image)
                <div class="col-md-4 mb-3">
                    <div class="position-relative">
                        <img src="{{ Storage::url($image->path) }}" 
                             alt="{{ __('messages.car_image') }}" 
                             class="img-fluid rounded">
                        <form action="{{ route('admin.cars.images.delete', $image) }}" 
                              method="POST" 
                              class="position-absolute" 
                              style="top: 10px; right: 10px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('{{ __('messages.delete_image_confirm') }}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @if($image->is_primary)
                            <span class="badge bg-primary position-absolute" style="top: 10px; left: 10px;">
                                {{ __('messages.primary_image') }}
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        {{ __('messages.no_images_uploaded') }}
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Upload Form -->
        <form action="{{ route('admin.cars.images.upload', $car) }}" 
              method="POST" 
              enctype="multipart/form-data"
              class="dropzone"
              id="carImagesDropzone">
            @csrf
            <div class="fallback">
                <input name="images[]" type="file" multiple>
            </div>
        </form>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<script>
Dropzone.options.carImagesDropzone = {
    paramName: "images",
    maxFilesize: 2, // MB
    acceptedFiles: ".jpeg,.jpg,.png",
    dictDefaultMessage: "{{ __('messages.drop_files_here') }}",
    init: function() {
        this.on("success", function(file, response) {
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        });
    }
};
</script>
@endpush 