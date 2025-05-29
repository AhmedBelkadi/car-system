@extends('layouts.user.app')

@section('title', 'Contact Us')
@section('meta_description', setting('meta_description'))

@section('content')
@include('layouts.user.header', ['title' => 'Contact Us', 'breadcrumb' => 'Contact Us'])

<div class="container py-5">
    <div class="row">
        <div class="col-lg-7 mb-5 mb-lg-0">
            <div class="content mb-5">
                <p>{{ setting('site_description') }}</p>
            </div>
            
            <div class="contact-form">
                <form>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control p-4" placeholder="Your Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="email" class="form-control p-4" placeholder="Your Email" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control p-4" placeholder="Subject" required>
                    </div>
                    <div class="form-group">
                        <textarea class="form-control" rows="5" placeholder="Message" required></textarea>
                    </div>
                    <button class="btn btn-primary py-3 px-5" type="submit">Send Message</button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="bg-light p-5 contact-info">
                <div class="mb-4">
                    <h5 class="text-primary">Get in touch</h5>
                    <p class="mb-4">Feel free to contact us through any of these channels</p>
                </div>
                @if(setting('company_address'))
                    <div class="mb-4">
                        <h5 class="text-primary">Address</h5>
                        <p class="mb-2">{{ setting('company_address') }}</p>
                    </div>
                @endif
                @if(setting('company_phone'))
                    <div class="mb-4">
                        <h5 class="text-primary">Phone</h5>
                        <p class="mb-2">{{ setting('company_phone') }}</p>
                    </div>
                @endif
                @if(setting('company_email'))
                    <div class="mb-4">
                        <h5 class="text-primary">Email</h5>
                        <p class="mb-2">{{ setting('company_email') }}</p>
                    </div>
                @endif
                @if(setting('business_hours'))
                    <div>
                        <h5 class="text-primary">Business Hours</h5>
                        <p class="mb-2">{!! nl2br(e(setting('business_hours'))) !!}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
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