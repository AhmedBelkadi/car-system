@extends('layouts.user.app')

@section('title', 'Contact Us')
@section('meta_description', setting('meta_description'))

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header">
        <h1 class="display-3 text-uppercase text-white mb-3">{{ __('messages.contact') }}</h1>
        <div class="d-inline-flex text-white">
            <h6 class="text-uppercase m-0"><a class="text-white" href="{{ route('home.index') }}">{{ __('messages.home') }}</a></h6>
            <h6 class="text-body m-0 px-3">/</h6>
            <h6 class="text-uppercase text-body m-0">{{ __('messages.contact') }}</h6>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Contact Start -->
    <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <h1 class="display-4 text-uppercase text-center mb-5">{{ __('messages.contact_us') }}</h1>
            <div class="row">
                <div class="col-lg-7 mb-2">
                    <div class="contact-form bg-light mb-4" style="padding: 30px;">
                        <form method="POST" action="{{ route('contact.store') }}">
                            @csrf
                            <div class="row">
                                <div class="col-6 form-group">
                                    <input type="text" name="name" class="form-control p-4" placeholder="{{ __('messages.your_name') }}" required>
                                </div>
                                <div class="col-6 form-group">
                                    <input type="email" name="email" class="form-control p-4" placeholder="{{ __('messages.your_email') }}" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text" name="subject" class="form-control p-4" placeholder="{{ __('messages.subject') }}" required>
                            </div>
                            <div class="form-group">
                                <textarea name="message" class="form-control py-3 px-4" rows="5" placeholder="{{ __('messages.message') }}" required></textarea>
                            </div>
                            <div>
                                <button class="btn btn-primary py-3 px-5" type="submit">{{ __('messages.send_message') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-5 mb-2">
                    <div class="bg-secondary d-flex flex-column justify-content-center px-5 mb-4" style="height: 435px;">
                        <div class="d-flex mb-3">
                            <i class="fa fa-2x fa-map-marker-alt text-primary flex-shrink-0 mr-3"></i>
                            <div class="mt-n1">
                                <h5 class="text-light">{{ __('messages.our_office') }}</h5>
                                <p>{{ setting('company_address', __('messages.default_address')) }}</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <i class="fa fa-2x fa-phone-alt text-primary flex-shrink-0 mr-3"></i>
                            <div class="mt-n1">
                                <h5 class="text-light">{{ __('messages.phone') }}</h5>
                                <p>{{ setting('company_phone', __('messages.default_phone')) }}</p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <i class="fa fa-2x fa-envelope text-primary flex-shrink-0 mr-3"></i>
                            <div class="mt-n1">
                                <h5 class="text-light">{{ __('messages.customer_service') }}</h5>
                                <p>{{ setting('company_email', __('messages.default_email')) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
@endsection

@push('styles')
<style>
    .content {
        line-height: 1.8;
    }
    .content p {
        margin-bottom: 1.5rem;
    }
    .contact-info {
        border-radius: 10px;
    }
    .contact-form .form-control {
        border-radius: 5px;
    }
</style>
@endpush 