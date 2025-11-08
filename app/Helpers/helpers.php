<?php

use App\Models\Term;
use App\Models\Setting;
use App\Models\AcademicYear;

// app/Helpers/helpers.php

if (!function_exists('format_currency')) {
    /**
     * Format amount with currency
     */
    function format_currency($amount, $currency = null)
    {
        if (!$currency) {
            $setting = \App\Models\Setting::where('setting_key', 'currency_symbol')->first();
            $currency = $setting ? $setting->setting_value : 'UGX';
        }
        return $currency . ' ' . number_format($amount, 2);
    }
}

if (!function_exists('get_setting')) {
    /**
     * Get a setting value by key
     */
    function get_setting($key, $default = null)
    {
        try {
            $setting = \App\Models\Setting::where('setting_key', $key)->first();
            
            if (!$setting) {
                return $default;
            }

            // Cast value based on type
            switch ($setting->setting_type) {
                case 'boolean':
                    return filter_var($setting->setting_value, FILTER_VALIDATE_BOOLEAN);
                case 'number':
                case 'integer':
                    return (int) $setting->setting_value;
                case 'float':
                case 'decimal':
                    return (float) $setting->setting_value;
                case 'json':
                case 'array':
                    return json_decode($setting->setting_value, true);
                default:
                    return $setting->setting_value;
            }
        } catch (\Exception $e) {
            return $default;
        }
    }
}

if (!function_exists('current_academic_year')) {
    /**
     * Get current academic year
     */
    function current_academic_year()
    {
        try {
            return \App\Models\AcademicYear::where('is_current', true)->first();
        } catch (\Exception $e) {
            return null;
        }
    }
}

if (!function_exists('current_term')) {
    /**
     * Get current term
     */
    function current_term()
    {
        try {
            $academicYear = current_academic_year();
            if (!$academicYear) {
                return null;
            }
            
            return \App\Models\Term::where('academic_year_id', $academicYear->id)
                ->whereDate('start_date', '<=', now())
                ->whereDate('end_date', '>=', now())
                ->first();
        } catch (\Exception $e) {
            return null;
        }
    }
}

if (!function_exists('school_name')) {
    /**
     * Get school name
     */
    function school_name()
    {
        return get_setting('school_name', 'School Management System');
    }
}