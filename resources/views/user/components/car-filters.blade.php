
<div class="row mb-5">
    <div class="col-lg-3 col-md-6 mb-3">
        <label class="form-label">{{ __('messages.category') }}</label>
        <select class="custom-select" id="category-filter">
            <option value="">{{ __('messages.all_categories') }}</option>
            @foreach($categories as $category)
                <option value="{{ $category['id'] }}" {{ request('category') == $category['id'] ? 'selected' : '' }}>
                    {{ $category['name'] }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <label class="form-label">{{ __('messages.price_range') }}</label>
        <div class="d-flex align-items-center">
            <input type="number" class="form-control" id="price-min" placeholder="{{ __('messages.min') }}" value="{{ request('min_price') }}">
            <span class="mx-2">-</span>
            <input type="number" class="form-control" id="price-max" placeholder="{{ __('messages.max') }}" value="{{ request('max_price') }}">
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <label class="form-label">{{ __('messages.name') }}</label>
        <select class="custom-select" id="name-filter">
            <option value="">{{ __('messages.all_cars') }}</option>
            @foreach($brands as $brand)
                <option value="{{ $brand }}" {{ request('name') == $brand ? 'selected' : '' }}>
                    {{ $brand }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <label class="form-label">{{ __('messages.availability') }}</label>
        <select class="custom-select" id="availability-filter">
            <option value="">{{ __('messages.all') }}</option>
            <option value="available" {{ request('availability') == 'available' ? 'selected' : '' }}>{{ __('messages.available_now') }}</option>
            <option value="unavailable" {{ request('availability') == 'unavailable' ? 'selected' : '' }}>{{ __('messages.not_available') }}</option>
        </select>
    </div>
</div> 