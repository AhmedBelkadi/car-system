@csrf

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="car_id">Car</label>
            <select name="car_id" id="car_id" class="form-control @error('car_id') is-invalid @enderror" required>
                <option value="">Select a car</option>
                @foreach($cars as $car)
                    <option value="{{ $car->id }}" {{ (old('car_id', $maintenance->car_id ?? '') == $car->id) ? 'selected' : '' }}>
                        {{ $car->name }} ({{ $car->license_plate }})
                    </option>
                @endforeach
            </select>
            @error('car_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="date">Date</label>
            <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" 
                   value="{{ old('date', $maintenance->date ?? now()->format('Y-m-d')) }}" required>
            @error('date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="cost">Cost ($)</label>
            <input type="number" name="cost" id="cost" class="form-control @error('cost') is-invalid @enderror" 
                   value="{{ old('cost', $maintenance->cost ?? '') }}" step="0.01" min="0" required>
            @error('cost')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" {{ (old('status', $maintenance->status ?? '') == $key) ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-12">
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" 
                      class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $maintenance->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> {{ isset($maintenance) ? 'Update Record' : 'Create Record' }}
    </button>
    <a href="{{ route('admin.maintenances.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to List
    </a>
</div> 