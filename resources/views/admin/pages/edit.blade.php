@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ __('messages.edit_page') }}: {{ $page->title }}</h1>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> {{ __('messages.back_to_list') }}
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.pages.update', $page->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="title">{{ __('messages.page_title') }}</label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title', $page->title) }}" 
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="banner_title">{{ __('messages.banner_title') }}</label>
                            <input type="text" 
                                   class="form-control @error('banner_title') is-invalid @enderror" 
                                   id="banner_title" 
                                   name="banner_title" 
                                   value="{{ old('banner_title', $page->banner_title) }}">
                            @error('banner_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="banner_description">{{ __('messages.banner_description') }}</label>
                    <textarea class="form-control @error('banner_description') is-invalid @enderror" 
                              id="banner_description" 
                              name="banner_description" 
                              rows="2">{{ old('banner_description', $page->banner_description) }}</textarea>
                    @error('banner_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="main_content">{{ __('messages.main_content') }}</label>
                    <textarea class="form-control @error('main_content') is-invalid @enderror" 
                              id="main_content" 
                              name="main_content" 
                              rows="4">{{ old('main_content', $page->main_content) }}</textarea>
                    @error('main_content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if($page->slug === 'services')
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('messages.sections') }}</h5>
                    </div>
                    <div class="card-body" id="services-container">
                        @foreach(old('sections', $page->getFormattedSections()) as $index => $section)
                        <div class="service-section border p-3 mb-3">
                            <div class="form-group">
                                <label>{{ __('messages.section_title') }}</label>
                                <input type="text" 
                                       class="form-control" 
                                       name="sections[{{ $index }}][title]" 
                                       value="{{ $section['title'] ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label>{{ __('messages.section_description') }}</label>
                                <textarea class="form-control" 
                                          name="sections[{{ $index }}][description]" 
                                          rows="2">{{ $section['description'] ?? '' }}</textarea>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm remove-service">{{ __('messages.remove_section') }}</button>
                        </div>
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <button type="button" class="btn btn-success" id="add-service">
                            <i class="fas fa-plus"></i> {{ __('messages.add_section') }}
                        </button>
                    </div>
                </div>
                @endif

                @if($page->slug === 'contact')
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('messages.contact_information') }}</h5>
                    </div>
                    <div class="card-body">
                        @php $contactInfo = $page->getContactInfo(); @endphp
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('messages.address') }}</label>
                                    <input type="text" 
                                           class="form-control" 
                                           name="contact_info[address]" 
                                           value="{{ old('contact_info.address', $contactInfo['address']) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('messages.phone') }}</label>
                                    <input type="text" 
                                           class="form-control" 
                                           name="contact_info[phone]" 
                                           value="{{ old('contact_info.phone', $contactInfo['phone']) }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('messages.email') }}</label>
                                    <input type="email" 
                                           class="form-control" 
                                           name="contact_info[email]" 
                                           value="{{ old('contact_info.email', $contactInfo['email']) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{{ __('messages.business_hours') }}</label>
                                    <textarea class="form-control" 
                                              name="contact_info[hours]" 
                                              rows="3">{{ old('contact_info.hours', $contactInfo['hours']) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('messages.meta_information') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="meta_title">{{ __('messages.meta_title') }}</label>
                            <input type="text" 
                                   class="form-control @error('meta_title') is-invalid @enderror" 
                                   id="meta_title" 
                                   name="meta_title" 
                                   value="{{ old('meta_title', $page->meta_title) }}">
                            @error('meta_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="meta_description">{{ __('messages.meta_description') }}</label>
                            <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                      id="meta_description" 
                                      name="meta_description" 
                                      rows="2">{{ old('meta_description', $page->meta_description) }}</textarea>
                            @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" 
                               class="custom-control-input" 
                               id="is_active" 
                               name="is_active" 
                               value="1" 
                               {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="is_active">{{ __('messages.is_active') }}</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ __('messages.save') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const servicesContainer = document.getElementById('services-container');
    const addServiceBtn = document.getElementById('add-service');

    if (addServiceBtn) {
        let serviceCount = document.querySelectorAll('.service-section').length;

        addServiceBtn.addEventListener('click', function() {
            const serviceHtml = `
                <div class="service-section border p-3 mb-3">
                    <div class="form-group">
                        <label>${ @json(__('messages.section_title')) }</label>
                        <input type="text" class="form-control" name="sections[${serviceCount}][title]">
                    </div>
                    <div class="form-group">
                        <label>${ @json(__('messages.section_description')) }</label>
                        <textarea class="form-control" name="sections[${serviceCount}][description]" rows="2"></textarea>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm remove-service">${ @json(__('messages.remove_section')) }</button>
                </div>
            `;
            servicesContainer.insertAdjacentHTML('beforeend', serviceHtml);
            serviceCount++;
        });

        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('remove-service')) {
                e.target.closest('.service-section').remove();
            }
        });
    }
});
</script>
@endpush 