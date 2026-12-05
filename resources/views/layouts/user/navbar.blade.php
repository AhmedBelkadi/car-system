<!-- Topbar Start -->
<div class="container-fluid bg-secondary py-3 px-lg-5 d-none d-lg-block">
    <div class="row">
        <div class="col-md-6 text-center text-lg-left mb-2 mb-lg-0">
            <div class="d-inline-flex align-items-center">
                @if(setting('company_phone'))
                    <a class="text-body pr-3" href="tel:{{ setting('company_phone') }}">
                        <i class="fa fa-phone-alt mr-2"></i>{{ setting('company_phone') }}
                    </a>
                @endif
                @if(setting('company_phone') && setting('company_email'))
                    <span class="text-body">|</span>
                @endif
                @if(setting('company_email'))
                    <a class="text-body px-3" href="mailto:{{ setting('company_email') }}">
                        <i class="fa fa-envelope mr-2"></i>{{ setting('company_email') }}
                    </a>
                @endif
            </div>
        </div>
        <div class="col-md-6 text-center text-lg-right">
            <div class="d-inline-flex align-items-center">
                @if(setting('facebook_url'))
                    <a class="text-body px-3" href="{{ setting('facebook_url') }}" target="_blank">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                @endif
                @if(setting('twitter_url'))
                    <a class="text-body px-3" href="{{ setting('twitter_url') }}" target="_blank">
                        <i class="fab fa-twitter"></i>
                    </a>
                @endif
                @if(setting('linkedin_url'))
                    <a class="text-body px-3" href="{{ setting('linkedin_url') }}" target="_blank">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                @endif
                @if(setting('instagram_url'))
                    <a class="text-body px-3" href="{{ setting('instagram_url') }}" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                @endif
                <a href="{{ route('lang.switch', 'en') }}">English</a> |
                <a href="{{ route('lang.switch', 'fr') }}">Français</a>

            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->


<!-- Navbar Start -->
    <div class="container-fluid position-relative nav-bar p-0">
        <div class="position-relative px-lg-5" style="z-index: 9;">
            <nav class="navbar navbar-expand-lg bg-secondary navbar-dark py-3 py-lg-0 pl-3 pl-lg-5">
                <a href="{{ route('home.index') }}" class="navbar-brand">
                    <h1 class="text-uppercase text-primary mb-1">{{ config('app.name', 'Royal Cars') }}</h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                    <div class="navbar-nav ml-auto py-0">
                        <a href="{{ route('home.index') }}" class="nav-item nav-link {{ request()->routeIs('home.index') ? 'active' : '' }}">{{ __('messages.home') }}</a>
                        <a href="{{ route('cars.index') }}" class="nav-item nav-link {{ request()->routeIs('cars.index') ? 'active' : '' }}">{{ __('messages.cars') }}</a>
                       
                        @auth
                            @if(auth()->user()->role->name === 'customer')
                                <a href="{{ route('user.reservations.index') }}" class="nav-item nav-link {{ request()->routeIs('user.reservations.index') ? 'active' : '' }}">{{ __('messages.reservations') }}</a>
                                <a href="{{ route('user.rentals.index') }}" class="nav-item nav-link {{ request()->routeIs('user.rentals.index') ? 'active' : '' }}">{{ __('messages.rentals') }}</a>
                                <a href="{{ route('user.profile.show') }}" class="nav-item nav-link {{ request()->routeIs('user.profile.show') ? 'active' : '' }}">{{ __('messages.profile') }}</a>
                            @endif
                        @endauth
                        <a href="{{ route('services.index') }}" class="nav-item nav-link {{ request()->routeIs('services.index') ? 'active' : '' }}">{{ __('messages.services') }}</a>
                        <a href="{{ route('about.index') }}" class="nav-item nav-link {{ request()->routeIs('about.index') ? 'active' : '' }}">{{ __('messages.about') }}</a>
                        <a href="{{ route('contact.index') }}" class="nav-item nav-link {{ request()->routeIs('contact.index') ? 'active' : '' }}">{{ __('messages.contact') }}</a>
                        <a href="{{ route('blog.index') }}" class="nav-item nav-link {{ request()->routeIs('blog.index') ? 'active' : '' }}">{{ __('messages.blog') }}</a>
                        @guest
                            <a href="{{ route('login') }}" class="nav-item nav-link">{{ __('messages.login') }}</a>
                            <a href="{{ route('register') }}" class="nav-item nav-link">{{ __('messages.register') }}</a>
                        @else
                        
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu rounded-0 m-0">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">{{ __('messages.logout') }}</button>
                                    </form>
                                </div>
                            </div>
                        @endguest
                    </div>
                </div>
            </nav>
        </div>
    </div>
<!-- Navbar End -->
