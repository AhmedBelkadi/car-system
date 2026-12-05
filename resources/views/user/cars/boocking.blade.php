@extends('layouts.user.app')

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header">
        <h1 class="display-3 text-uppercase text-white mb-3">{{ __('messages.car_booking') }}</h1>
        <div class="d-inline-flex text-white">
            <h6 class="text-uppercase m-0"><a class="text-white" href="{{ route('home.index') }}">{{ __('messages.home') }}</a></h6>
            <h6 class="text-body m-0 px-3">/</h6>
            <h6 class="text-uppercase text-body m-0">{{ __('messages.booking') }}</h6>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Booking Start -->
    <div class="container-fluid pb-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="mb-4">{{ __('messages.booking_details') }}</h2>
                    <div class="mb-5">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>{{ __('messages.pickup_date') }}</label>
                                <div class="date" id="date1" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input" data-target="#date1"
                                        data-toggle="datetimepicker" placeholder="{{ __('messages.select_date') }}" />
                                </div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>{{ __('messages.return_date') }}</label>
                                <div class="date" id="date2" data-target-input="nearest">
                                    <input type="text" class="form-control datetimepicker-input" data-target="#date2"
                                        data-toggle="datetimepicker" placeholder="{{ __('messages.select_date') }}" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>{{ __('messages.pickup_location') }}</label>
                                <select class="custom-select">
                                    <option selected>{{ __('messages.select_location') }}</option>
                                    <option value="1">{{ __('messages.location_1') }}</option>
                                    <option value="2">{{ __('messages.location_2') }}</option>
                                    <option value="3">{{ __('messages.location_3') }}</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>{{ __('messages.return_location') }}</label>
                                <select class="custom-select">
                                    <option selected>{{ __('messages.select_location') }}</option>
                                    <option value="1">{{ __('messages.location_1') }}</option>
                                    <option value="2">{{ __('messages.location_2') }}</option>
                                    <option value="3">{{ __('messages.location_3') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>{{ __('messages.adults') }}</label>
                                <select class="custom-select">
                                    <option selected>{{ __('messages.select_adults') }}</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>{{ __('messages.driver_age') }}</label>
                                <select class="custom-select">
                                    <option selected>{{ __('messages.select_age') }}</option>
                                    <option value="1">18-25</option>
                                    <option value="2">26-40</option>
                                    <option value="3">41-60</option>
                                    <option value="4">61+</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <h2 class="mb-4">{{ __('messages.personal_details') }}</h2>
                    <div class="mb-5">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>{{ __('messages.first_name') }}</label>
                                <input type="text" class="form-control" placeholder="{{ __('messages.enter_first_name') }}">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>{{ __('messages.last_name') }}</label>
                                <input type="text" class="form-control" placeholder="{{ __('messages.enter_last_name') }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>{{ __('messages.email') }}</label>
                                <input type="email" class="form-control" placeholder="{{ __('messages.enter_email') }}">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>{{ __('messages.phone') }}</label>
                                <input type="text" class="form-control" placeholder="{{ __('messages.enter_phone') }}">
                            </div>
                        </div>
                    </div>
                    <h2 class="mb-4">{{ __('messages.payment_details') }}</h2>
                    <div class="form-group">
                        <label>{{ __('messages.card_number') }}</label>
                        <input type="text" class="form-control" placeholder="{{ __('messages.enter_card_number') }}">
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>{{ __('messages.expiry_date') }}</label>
                            <input type="text" class="form-control" placeholder="{{ __('messages.mm_yy') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>{{ __('messages.cvv') }}</label>
                            <input type="text" class="form-control" placeholder="{{ __('messages.enter_cvv') }}">
                        </div>
                    </div>
                    <button class="btn btn-block btn-primary py-3">{{ __('messages.reserve_now') }}</button>
                </div>
                <div class="col-lg-4">
                    <div class="bg-secondary p-5 mb-5">
                        <h2 class="text-primary mb-4">{{ __('messages.booking_summary') }}</h2>
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="terms">
                                <label class="custom-control-label" for="terms">{{ __('messages.agree_terms') }}</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="newsletter">
                                <label class="custom-control-label" for="newsletter">{{ __('messages.subscribe_newsletter') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Booking End -->
@endsection
