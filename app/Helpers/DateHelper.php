<?php

use Carbon\Carbon;

if (!function_exists('isInPastDateOnly')) {
    function isInPastDateOnly(Carbon $date): bool
    {
        return $date->lt(now()->timezone(config('app.timezone'))->startOfDay());
    }
}
