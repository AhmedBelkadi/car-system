<!-- Team Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <h1 class="display-1 text-primary text-center">04</h1>
        <h1 class="display-4 text-uppercase text-center mb-5">Meet Our Team</h1>
        <div class="owl-carousel team-carousel position-relative" style="padding: 0 30px;">
            @foreach ($members as $member)
                <div class="team-item">
                    <img class="img-fluid w-100" src="{{ asset($member['image']) }}" alt="{{ $member['name'] }}">
                    <div class="position-relative py-4">
                        <h4 class="text-uppercase">{{ $member['name'] }}</h4>
                        <p class="m-0">{{ $member['designation'] }}</p>
                        <div class="team-social position-absolute w-100 h-100 d-flex align-items-center justify-content-center">
                            @if (!empty($member['twitter']))
                                <a class="btn btn-lg btn-primary btn-lg-square mx-1" href="{{ $member['twitter'] }}"><i class="fab fa-twitter"></i></a>
                            @endif
                            @if (!empty($member['facebook']))
                                <a class="btn btn-lg btn-primary btn-lg-square mx-1" href="{{ $member['facebook'] }}"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if (!empty($member['linkedin']))
                                <a class="btn btn-lg btn-primary btn-lg-square mx-1" href="{{ $member['linkedin'] }}"><i class="fab fa-linkedin-in"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Team End -->
