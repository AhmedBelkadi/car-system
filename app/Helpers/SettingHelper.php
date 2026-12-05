<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('setting')) {
    /**
     * Get a setting value from the database.
     *
     * @param string $key The setting key
     * @param mixed $default Default value if setting doesn't exist
     * @return mixed
     */
    function setting($key, $default = null) {
        $cacheKey = "setting.{$key}";

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($key, $default) {
            try {
                $setting = Setting::where('key', $key)->first();

                if (!$setting) {
                    return $default;
                }

                $value = $setting->value;

                // Return null for empty values
                if ($value === null || $value === '') {
                    return $default;
                }

                // Try to decode JSON
                if (is_string($value)) {
                    $decoded = json_decode($value, true);

                    // If it's valid JSON and is array or object, return decoded value
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        return $decoded;
                    }
                }

                return $value;
            } catch (\Exception $e) {
                report($e); // Log the error
                return $default;
            }
        });
    }
}

if (!function_exists('settings')) {
    /**
     * Get multiple settings at once.
     *
     * @param array $keys Array of setting keys
     * @param array $defaults Default values for keys
     * @return array
     */
    function settings(array $keys, array $defaults = []) {
        $result = [];
        
        foreach ($keys as $key) {
            $result[$key] = setting($key, $defaults[$key] ?? null);
        }
        
        return $result;
    }
} 

