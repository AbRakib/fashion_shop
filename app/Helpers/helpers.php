<?php

use Carbon\Carbon;

if (! function_exists('currencyInfo')) {
    function currencyInfo() {
        return [
            'sign'   => '৳',
            'symbol' => '৳',
            'name'   => 'TK',
            'iso'    => 'BDT',
        ];
    }
}

if (! function_exists('format_number')) {
    function format_number($value) {
        return rtrim(rtrim(number_format((float) $value, 6, '.', ''), '0'), '.');
    }
}

if (! function_exists('formatDate')) {
    function formatDate($date, $format = 'd M, Y') {
        if (empty($date)) {
            return null;
        }
        return Carbon::parse($date)->format($format);
    }
}
