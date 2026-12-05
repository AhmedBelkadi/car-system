<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <h1 class="display-1 text-primary text-center">{{ $subtitle }}</h1>
        <h1 class="display-4 text-uppercase text-center mb-5">{{ $title }}</h1>

        @if(!empty($categories) && !empty($brands))
            <x-car-filters :categories="$categories" :brands="$brands" />
        @endif

        <!-- Cars Grid -->
        <div class="row">
            @forelse ($cars as $car)
                <x-car-card :car="$car" />
            @empty
                <div class="col-12 text-center py-5">
                    <h3>{{ __('messages.no_cars_available') }}</h3>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($cars instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="d-flex justify-content-center mt-4">
                {{ $cars->links() }}
            </div>
        @endif
    </div>
</div>

@section('scripts')
<script type="module">
    import { CarFilters } from '{{ asset('assets/js/components/car-filters.js') }}';
    document.addEventListener('DOMContentLoaded', () => {
        new CarFilters();
    });
</script>
@endsection