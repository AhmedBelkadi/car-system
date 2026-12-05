<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <h1 class="display-1 text-primary text-center">{{ $subtitle }}</h1>
        <h1 class="display-4 text-uppercase text-center mb-5">{{ $title }}</h1>
        <div class="row">
            @foreach ($services as $index => $service)
                <div class="col-lg-4 col-md-6 mb-2">
                    <div class="service-item {{ $service['active'] ?? false ? 'active' : '' }} d-flex flex-column justify-content-center px-4 mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center justify-content-center bg-primary ml-n4" style="width: 80px; height: 80px;">
                                <i class="fa fa-2x {{ $service['icon'] }} text-secondary"></i>
                            </div>
                            <h1 class="display-2 text-white mt-n2 m-0">{{ sprintf('%02d', $index + 1) }}</h1>
                        </div>
                        <h4 class="text-uppercase mb-3">{{ $service['title'] }}</h4>
                        <p class="m-0">{{ $service['description'] ?? 'Kasd dolor no lorem nonumy sit labore tempor at justo rebum rebum stet, justo elitr dolor amet sit sea sed' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
