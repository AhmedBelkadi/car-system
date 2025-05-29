<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Car Rental System') }}</title>
    @include('layouts.links')
</head>
<body>
@include('layouts.user.navbar')
@include('layouts.user.start-search')

@yield('content')

@include('layouts.user.vendor')
@include('layouts.user.footer')
<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>
@include('layouts.scripts')
@yield('scripts')
</body>
</html>
