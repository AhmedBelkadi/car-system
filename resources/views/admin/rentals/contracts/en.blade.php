<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('messages.rental_contract') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 40px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .section {
            margin-bottom: 20px;
        }
        .signatures {
            margin-top: 50px;
        }
        .signature-line {
            border-top: 1px solid black;
            width: 200px;
            margin-top: 50px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ __('messages.car_rental_agreement') }}</h1>
        <p>{{ __('messages.contract_no') }}: {{ $rental->id }}</p>
        <p>{{ __('messages.date') }}: {{ $rental->created_at->format('F d, Y') }}</p>
    </div>

    <div class="section">
        <h2>1. {{ __('messages.parties') }}</h2>
        <p><strong>{{ __('messages.lessor') }}:</strong> {{ config('app.name') }}</p>
        <p><strong>{{ __('messages.lessee') }}:</strong> {{ $rental->user->name }}</p>
    </div>

    <div class="section">
        <h2>2. {{ __('messages.vehicle_details') }}</h2>
        <p><strong>{{ __('messages.make') }}:</strong> {{ $rental->car->brand }}</p>
        <p><strong>{{ __('messages.model') }}:</strong> {{ $rental->car->model }}</p>
        <p><strong>{{ __('messages.year') }}:</strong> {{ $rental->car->year }}</p>
        <p><strong>{{ __('messages.license_plate') }}:</strong> {{ $rental->car->license_plate }}</p>
    </div>

    <div class="section">
        <h2>3. {{ __('messages.rental_period') }}</h2>
        <p><strong>{{ __('messages.start_date') }}:</strong> {{ $rental->start_date->format('F d, Y') }}</p>
        <p><strong>{{ __('messages.end_date') }}:</strong> {{ $rental->end_date->format('F d, Y') }}</p>
    </div>

    <div class="section">
        <h2>4. {{ __('messages.rental_charges') }}</h2>
        <p><strong>{{ __('messages.daily_rate') }}:</strong> ${{ number_format($rental->car->daily_rate, 2) }}</p>
        <p><strong>{{ __('messages.total_amount') }}:</strong> ${{ number_format($rental->total_amount, 2) }}</p>
    </div>

    <div class="section">
        <h2>5. {{ __('messages.terms_and_conditions') }}</h2>
        <ol>
            <li>{{ __('messages.return_condition') }}</li>
            <li>{{ __('messages.fuel_responsibility') }}</li>
            <li>{{ __('messages.illegal_use') }}</li>
            <li>{{ __('messages.valid_license') }}</li>
            <li>{{ __('messages.insurance_included') }}</li>
        </ol>
    </div>

    <div class="signatures">
        <div style="float: left; width: 45%;">
            <div class="signature-line"></div>
            <p>{{ __('messages.lessor_signature') }}</p>
        </div>
        <div style="float: right; width: 45%;">
            <div class="signature-line"></div>
            <p>{{ __('messages.lessee_signature') }}</p>
        </div>
    </div>
</body>
</html> 