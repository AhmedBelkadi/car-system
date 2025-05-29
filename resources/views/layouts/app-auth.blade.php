<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - @yield('title', 'Dashboard')</title>

    @include('layouts.links')

</head>
<body>
    <div class="">
            <div class="container-fluid">
                @yield('content')
            </div>
    </div>
    @include('layouts.scripts')
</body>
</html>
