<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    function setting($key, $default = null) {
        $value = optional(Setting::where('key', $key)->first())->value ?? $default;

        // Try to decode if it's a valid JSON string
        if (is_string($value) && is_array(json_decode($value, true))) {
            return json_decode($value, true);
        }

        return $value;
    }
}

