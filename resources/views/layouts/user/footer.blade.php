<!-- Footer Start -->
<div class="container-fluid bg-secondary py-5 px-sm-3 px-md-5" style="margin-top: 90px;">
    <div class="row pt-5">
        <!-- Contact Info -->
        <div class="col-lg-3 col-md-6 mb-5">
            <h4 class="text-uppercase text-light mb-4">{{ __('messages.get_in_touch') }}</h4>
            <p class="mb-2">
                <i class="fa fa-map-marker-alt text-white mr-3"></i>
                {{ setting('company_address') }}
            </p>
            <p class="mb-2">
                <i class="fa fa-phone-alt text-white mr-3"></i>
                {{ setting('company_phone') }}
            </p>
            <p>
                <i class="fa fa-envelope text-white mr-3"></i>
                {{ setting('company_email') }}
            </p>
            <h6 class="text-uppercase text-white py-2">Follow Us</h6>
            <div class="d-flex justify-content-start">
                @if(setting('twitter_url'))
                    <a class="btn btn-lg btn-dark btn-lg-square mr-2" href="{{ setting('twitter_url') }}" target="_blank">
                        <i class="fab fa-twitter"></i>
                    </a>
                @endif
                @if(setting('facebook_url'))
                    <a class="btn btn-lg btn-dark btn-lg-square mr-2" href="{{ setting('facebook_url') }}" target="_blank">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                @endif
                @if(setting('linkedin_url'))
                    <a class="btn btn-lg btn-dark btn-lg-square mr-2" href="{{ setting('linkedin_url') }}" target="_blank">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                @endif
                @if(setting('instagram_url'))
                    <a class="btn btn-lg btn-dark btn-lg-square" href="{{ setting('instagram_url') }}" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                @endif
            </div>
        </div>

        <!-- Quick Links -->
        <div class="col-lg-3 col-md-6 mb-5">
            <h4 class="text-uppercase text-light mb-4">{{ __('messages.quick_links') }}</h4>
            <div class="d-flex flex-column justify-content-start">
                <a class="text-body mb-2" href="{{ route('home.index') }}">
                    <i class="fa fa-angle-right text-white mr-2"></i>{{ __('messages.home') }}
                </a>
                <a class="text-body mb-2" href="{{ route('about.index') }}">
                    <i class="fa fa-angle-right text-white mr-2"></i>{{ __('messages.about_us') }}
                </a>
                <a class="text-body mb-2" href="{{ route('services.index') }}">
                    <i class="fa fa-angle-right text-white mr-2"></i>{{ __('messages.services') }}
                </a>
                <a class="text-body mb-2" href="{{ route('cars.index') }}">
                    <i class="fa fa-angle-right text-white mr-2"></i>{{ __('messages.cars') }}
                </a>
                <a class="text-body" href="{{ route('contact.index') }}">
                    <i class="fa fa-angle-right text-white mr-2"></i>{{ __('messages.contact_us') }}
                </a>
            </div>
        </div>

        <!-- Business Hours -->
        <div class="col-lg-3 col-md-6 mb-5">
            <h4 class="text-uppercase text-light mb-4">{{ __('messages.business_hours') }}</h4>
            {!! nl2br(e(setting('business_hours'))) !!}
        </div>

        <!-- Newsletter -->
        <div class="col-lg-3 col-md-6 mb-5">
            <h4 class="text-uppercase text-light mb-4">{{ __('messages.newsletter') }}</h4>
            <p class="mb-4">{{ setting('newsletter_description', __('messages.subscribe_to_our_newsletter_to_get_the_latest_updates_and_offers')) }}</p>
            <div class="w-100">
                <form action="" method="POST" class="input-group">
                    @csrf
                    <input type="email" name="email" class="form-control border-light" style="padding: 25px;" placeholder="Your Email">
                    <div class="input-group-append">
                        <button class="btn btn-primary px-3">Sign Up</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Copyright -->
<div class="container-fluid bg-secondary py-4 px-sm-3 px-md-5">
    <p class="mb-2 text-center text-body">
        &copy; {{ date('Y') }} <a href="{{ url('/') }}">{{ setting('site_name') }}</a>. {{ setting('footer_text') }}
    </p>
    <p class="m-0 text-center text-body">
        {{ setting('footer_description') }}
    </p>
</div>
<!-- Footer End -->



