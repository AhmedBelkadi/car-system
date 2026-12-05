<!-- About Start -->
<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <h1 class="display-1 text-primary text-center">{{ $subtitle }}</h1>
        <h1 class="display-4 text-uppercase text-center mb-5">
            {!! $title !!}
        </h1>
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <img class="w-75 mb-4" src="{{ $image }}" alt="">
                <p>{!! $description !!}</p>
            </div>
        </div>

        <div class="row mt-3">
            @foreach ($features as $feature)
                <div class="col-lg-4 mb-2">
                    <div class="d-flex align-items-center {{ $feature['bg'] ?? 'bg-light' }} p-4 mb-4" style="height: 150px;">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 bg-primary ml-n4 mr-4" style="width: 100px; height: 100px;">
                            <i class="fa fa-2x {{ $feature['icon'] ?? '' }} text-secondary"></i>
                        </div>
                        <h4 class="text-uppercase m-0 {{ $feature['textColor'] ?? '' }}">
                            {{ $feature['text'] ?? '' }}
                        </h4>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- About End -->
